<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        Booking::expireStale();

        $bookings = Booking::with(['user', 'court.venue', 'court.category', 'payment'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->when($request->filled('date'), fn ($q) => $q->whereDate('play_date', $request->query('date')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $t = '%'.$request->query('q').'%';
                $q->where(fn ($w) => $w->where('code', 'like', $t)->orWhereHas('user', fn ($u) => $u->where('name', 'like', $t)));
            })
            ->latest('play_date')->latest('start_hour')
            ->paginate(12)->withQueryString();

        return view('admin.bookings', ['bookings' => $bookings, 'filters' => $request->only(['status', 'date', 'q'])]);
    }
}
