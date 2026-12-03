<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Venue;

class PageController extends Controller
{
    public function about()
    {
        return view('public.about', [
            'venueCount' => Venue::active()->count(),
            'bookingCount' => Booking::count(),
        ]);
    }

    public function help()
    {
        return view('public.help');
    }
}
