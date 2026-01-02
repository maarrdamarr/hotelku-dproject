<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $role = strtolower($user->role->name ?? 'customer');

        $viewData = [
            'role' => $role,
            'totalHotel' => null,
            'totalBooking' => null,
            'totalRevenue' => null,
            'pendingPayments' => null,
            'latestBookings' => collect(),
            'myBookings' => collect(),
            'customerStats' => [],
        ];

        if (in_array($role, ['admin', 'kasir'])) {
            $viewData['totalHotel'] = Hotel::count();
            $viewData['totalBooking'] = Booking::count();
            $viewData['totalRevenue'] = Payment::where('status', 'completed')->sum('amount');
            $viewData['pendingPayments'] = Booking::whereDoesntHave('payment')->count();
            $viewData['latestBookings'] = Booking::with(['user', 'hotel', 'payment'])
                ->latest()
                ->take(6)
                ->get();
        } else {
            $bookingBase = Booking::where('user_id', $user->id);

            $viewData['customerStats'] = [
                'total' => (clone $bookingBase)->count(),
                'unpaid' => (clone $bookingBase)->doesntHave('payment')->count(),
                'confirmed' => (clone $bookingBase)->where('status', 'confirmed')->count(),
            ];

            $viewData['myBookings'] = $bookingBase
                ->with(['hotel', 'payment'])
                ->latest()
                ->take(6)
                ->get();
        }

        return view('dashboard', $viewData);
    }
}
