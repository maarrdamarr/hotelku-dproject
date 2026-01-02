<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\BookingRoom;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function create($hotelId)
    {
        $hotel = Hotel::with(['roomTypes', 'rooms.roomType'])
            ->findOrFail($hotelId);

        if ($hotel->rooms->where('status', 'available')->isEmpty()) {
            return redirect('/hotel/'.$hotelId)
                ->with('error', 'Tidak ada kamar tersedia untuk dipesan.');
        }

        return view('booking.create', compact('hotel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'hotel_id' => 'required',
            'room_id' => 'required',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'quantity' => 'required|integer|min:1'
        ]);

        $room = Room::where('status', 'available')->findOrFail($request->room_id);

        if ($room->hotel_id != $request->hotel_id) {
            return back()->withErrors(['room_id' => 'Kamar tidak sesuai dengan hotel yang dipilih.']);
        }

        $nights = Carbon::parse($request->check_in)
            ->diffInDays($request->check_out);

        $totalAmount = $room->roomType->base_price * $nights * $request->quantity;

        $booking = Booking::create([
            'booking_code' => 'BK-' . strtoupper(Str::random(8)),
            'user_id' => Auth::id(),
            'hotel_id' => $request->hotel_id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'total_nights' => $nights,
            'total_amount' => $totalAmount,
            'status' => 'pending'
        ]);

        BookingRoom::create([
            'booking_id' => $booking->id,
            'room_id' => $room->id,
            'quantity' => $request->quantity,
            'price_per_night' => $room->roomType->base_price
        ]);

        return redirect()->route('booking.my')
            ->with('success','Booking berhasil dibuat, silakan lakukan pembayaran.');
    }

    public function myBookings()
    {
        $bookings = Booking::where('user_id', Auth::id())
            ->with(['rooms.room.roomType','payment','hotel'])
            ->latest()
            ->get();

        return view('booking.my', compact('bookings'));
    }
}
