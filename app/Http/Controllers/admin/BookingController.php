<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user','hotel','rooms.room.roomType','payment'])
            ->latest()
            ->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function updateStatus($id, $status)
    {
        $allowed = ['pending','confirmed','checked_in','checked_out','cancelled'];
        if (! in_array($status, $allowed)) {
            abort(400, 'Status tidak valid');
        }

        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $status]);

        return back()->with('success','Status booking diperbarui.');
    }
}
