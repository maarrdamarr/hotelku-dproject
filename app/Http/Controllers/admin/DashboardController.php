<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Hotel;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'totalHotel' => Hotel::count(),
            'totalBooking' => Booking::count(),
            'totalRevenue' => Payment::where('status','completed')->sum('amount')
        ]);
    }
}
