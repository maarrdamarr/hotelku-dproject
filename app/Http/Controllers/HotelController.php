<?php

namespace App\Http\Controllers;

use App\Models\Hotel;

class HotelController extends Controller
{
    public function index()
    {
        $hotels = Hotel::with('roomTypes')->get();
        return view('welcome', compact('hotels'));
    }

    public function show($id)
    {
        $hotel = Hotel::with(['roomTypes','rooms'])->findOrFail($id);
        return view('hotels.show', compact('hotel'));
    }
}
