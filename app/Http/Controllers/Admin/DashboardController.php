<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Models\Venue;
use App\Support\Stats;

class DashboardController extends Controller
{
    public function index()
    {
        Booking::expireStale();

        $stats = [
            'owners' => User::where('role', 'owner')->count(),
            'customers' => User::where('role', 'customer')->count(),
            'venues' => Venue::where('status', 'active')->count(),
            'bookings' => Booking::count(),
            'revenue' => (int) Payment::where('status', 'paid')->sum('amount'),
            'month_revenue' => (int) Payment::where('status', 'paid')->whereMonth('paid_at', now()->month)->whereYear('paid_at', now()->year)->sum('amount'),
        ];

        return view('admin.dashboard', [
            'stats' => $stats,
            'pendingVenues' => Venue::with('owner')->where('status', 'pending')->latest()->get(),
            'recent' => Booking::with(['user', 'court.venue', 'payment'])->latest()->take(6)->get(),
            'bookingChart' => Stats::bookingsByDay(14),
            'revenueChart' => Stats::revenueByDay(14),
            'categoryChart' => Stats::bookingsByCategory(),
        ]);
    }
}
