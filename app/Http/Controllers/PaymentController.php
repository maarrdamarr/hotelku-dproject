<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function pay($bookingId)
    {
        $booking = Booking::with('payment')->findOrFail($bookingId);

        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->payment) {
            return redirect()->route('booking.my')
                ->with('success','Booking sudah dibayar.');
        }

        return view('payment.pay', compact('booking'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'booking_id' => 'required',
            'method' => 'required|in:cash,transfer,e-wallet'
        ]);

        $booking = Booking::with('payment')->findOrFail($request->booking_id);

        if ($booking->user_id !== Auth::id()) {
            abort(403);
        }

        if ($booking->payment) {
            return redirect()->route('booking.my')
                ->with('success','Booking sudah dibayar.');
        }

        Payment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->total_amount,
            'method' => $request->method,
            'status' => 'completed',
            'paid_at' => now()
        ]);

        $booking->update([
            'status' => 'confirmed'
        ]);

        return redirect()->route('booking.my')
            ->with('success','Pembayaran berhasil.');
    }
}
