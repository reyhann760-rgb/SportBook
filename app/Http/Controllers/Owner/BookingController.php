<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    private function own(Booking $booking): Booking
    {
        abort_unless($booking->court->venue->owner_id === auth()->id(), 403);
        return $booking;
    }

    public function index(Request $request)
    {
        Booking::expireStale();
        $owner = auth()->user();

        $bookings = Booking::with(['user', 'court.venue', 'court.category', 'payment'])
            ->whereHas('court.venue', fn ($q) => $q->where('owner_id', $owner->id))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->when($request->filled('venue'), fn ($q) => $q->whereHas('court', fn ($c) => $c->where('venue_id', $request->query('venue'))))
            ->when($request->filled('date'), fn ($q) => $q->whereDate('play_date', $request->query('date')))
            ->latest('play_date')->latest('start_hour')
            ->paginate(10)->withQueryString();

        return view('owner.bookings', [
            'bookings' => $bookings,
            'venues' => $owner->venues()->orderBy('name')->get(),
            'filters' => $request->only(['status', 'venue', 'date']),
        ]);
    }

    public function updateStatus(Request $request, Booking $booking)
    {
        $this->own($booking);
        $action = $request->validate(['action' => ['required', 'in:confirm,complete,cancel']])['action'];

        $allowed = [
            'confirm' => ['pending'],
            'complete' => ['confirmed'],
            'cancel' => ['pending', 'confirmed'],
        ];
        if (! in_array($booking->status, $allowed[$action], true)) {
            return back()->with('error', 'Perubahan status tidak valid untuk booking ini.');
        }

        $newStatus = ['confirm' => 'confirmed', 'complete' => 'completed', 'cancel' => 'cancelled'][$action];
        $booking->update(['status' => $newStatus]);

        if ($newStatus === 'cancelled' && $booking->payment?->status === 'paid') {
            $booking->payment->update(['status' => 'refunded']);
        }

        return back()->with('success', 'Status reservasi '.$booking->code.' diperbarui.');
    }

    public function markPaid(Booking $booking)
    {
        $this->own($booking);

        if ($booking->status === 'cancelled' || $booking->payment?->status === 'paid') {
            return back()->with('error', 'Pembayaran tidak dapat ditandai lunas.');
        }

        \App\Models\Payment::updateOrCreate(['booking_id' => $booking->id], [
            'method' => $booking->payment?->method ?? 'venue',
            'amount' => $booking->total_price,
            'status' => 'paid',
            'paid_at' => now(),
            'reference' => 'PAY-'.strtoupper(\Illuminate\Support\Str::random(8)),
        ]);

        return back()->with('success', 'Pembayaran '.$booking->code.' ditandai lunas.');
    }
}
