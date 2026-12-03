<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Court;
use App\Models\Payment;
use App\Support\Stats;

class DashboardController extends Controller
{
    public function index()
    {
        Booking::expireStale();
        $owner = auth()->user();
        $ownerFilter = fn ($q) => $q->where('owner_id', $owner->id);

        $bookings = Booking::whereHas('court.venue', $ownerFilter);

        $stats = [
            'venues' => $owner->venues()->count(),
            'courts' => Court::whereHas('venue', $ownerFilter)->count(),
            'month_bookings' => (clone $bookings)->where('status', '!=', 'cancelled')->whereMonth('play_date', now()->month)->whereYear('play_date', now()->year)->count(),
            'pending' => (clone $bookings)->whereIn('status', ['pending', 'confirmed'])->whereDate('play_date', '>=', now()->toDateString())->count(),
            'month_revenue' => (int) Payment::where('status', 'paid')
                ->whereHas('booking', fn ($b) => $b->whereHas('court.venue', $ownerFilter)->whereMonth('play_date', now()->month)->whereYear('play_date', now()->year))
                ->sum('amount'),
        ];

        $recent = Booking::with(['user', 'court.venue', 'payment'])
            ->whereHas('court.venue', $ownerFilter)
            ->latest()->take(6)->get();

        return view('owner.dashboard', [
            'stats' => $stats,
            'recent' => $recent,
            'revenueChart' => Stats::revenueByDay(14, $owner->id),
            'categoryChart' => Stats::bookingsByCategory($owner->id),
        ]);
    }
}
