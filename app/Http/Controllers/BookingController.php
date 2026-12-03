<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Court;
use App\Models\Payment;
use App\Models\Review;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    private function mine(Booking $booking): Booking
    {
        abort_unless($booking->user_id === auth()->id(), 403);
        return $booking->load(['court.venue', 'court.category', 'payment', 'review']);
    }

    public function dashboard()
    {
        Booking::expireStale();
        $user = auth()->user();
        $base = $user->bookings();

        $stats = [
            'total' => (clone $base)->count(),
            'upcoming' => (clone $base)->whereIn('status', ['pending', 'confirmed'])->whereDate('play_date', '>=', now()->toDateString())->count(),
            'completed' => (clone $base)->where('status', 'completed')->count(),
            'spent' => (int) Payment::where('status', 'paid')->whereHas('booking', fn ($q) => $q->where('user_id', $user->id))->sum('amount'),
        ];

        $upcoming = $user->bookings()->with(['court.venue', 'court.category', 'payment'])
            ->whereIn('status', ['pending', 'confirmed'])
            ->whereDate('play_date', '>=', now()->toDateString())
            ->orderBy('play_date')->orderBy('start_hour')->take(5)->get();

        $recent = $user->bookings()->with(['court.venue', 'payment'])->latest()->take(5)->get();

        return view('customer.dashboard', compact('stats', 'upcoming', 'recent'));
    }

    public function index(Request $request)
    {
        Booking::expireStale();
        $status = $request->query('status');
        $bookings = auth()->user()->bookings()
            ->with(['court.venue', 'court.category', 'payment', 'review'])
            ->when($status, fn ($q) => $q->where('status', $status))
            ->latest('play_date')->latest('start_hour')
            ->paginate(8)->withQueryString();

        return view('customer.bookings', compact('bookings', 'status'));
    }

    public function store(Request $request, Venue $venue)
    {
        abort_unless($venue->status === 'active', 404);

        $data = $request->validate([
            'court_id' => ['required', 'integer'],
            'play_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'start_hour' => ['required', 'integer', 'between:0,23'],
            'duration' => ['required', 'integer', 'between:1,4'],
            'notes' => ['nullable', 'string', 'max:200'],
        ], [
            'play_date.after_or_equal' => 'Tanggal main tidak boleh sebelum hari ini.',
            'court_id.required' => 'Silakan pilih lapangan.',
            'start_hour.required' => 'Silakan pilih jam mulai.',
        ]);

        $court = Court::where('venue_id', $venue->id)->where('is_active', true)->find($data['court_id']);
        if (! $court) {
            throw ValidationException::withMessages(['court_id' => 'Lapangan tidak tersedia.']);
        }

        $start = (int) $data['start_hour'];
        $end = $start + (int) $data['duration'];

        if ($start < $venue->open_hour || $end > $venue->close_hour) {
            throw ValidationException::withMessages(['start_hour' => sprintf('Jam operasional %02d:00 - %02d:00.', $venue->open_hour, $venue->close_hour)]);
        }
        if ($data['play_date'] === now()->toDateString() && $start <= (int) now()->format('G')) {
            throw ValidationException::withMessages(['start_hour' => 'Jam tersebut sudah lewat.']);
        }

        Booking::expireStale();

        $booking = DB::transaction(function () use ($court, $data, $start, $end, $request) {
            Court::whereKey($court->id)->lockForUpdate()->first();

            if (! $court->isFree($data['play_date'], $start, $end)) {
                throw ValidationException::withMessages(['start_hour' => 'Maaf, slot tersebut baru saja dipesan orang lain. Pilih jam lain.']);
            }

            return Booking::create([
                'code' => Booking::generateCode(),
                'user_id' => $request->user()->id,
                'court_id' => $court->id,
                'play_date' => $data['play_date'],
                'start_hour' => $start,
                'end_hour' => $end,
                'total_price' => $court->price_per_hour * ($end - $start),
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,
            ]);
        });

        return redirect()->route('bookings.pay', $booking)->with('success', 'Booking dibuat. Selesaikan pembayaran dalam 60 menit.');
    }

    public function show(Booking $booking)
    {
        $booking = $this->mine($booking);
        return view('customer.booking-show', compact('booking'));
    }

    public function payForm(Booking $booking)
    {
        $booking = $this->mine($booking);

        if ($booking->status !== 'pending') {
            return redirect()->route('bookings.show', $booking);
        }

        return view('customer.pay', ['booking' => $booking, 'methods' => Payment::METHODS]);
    }

    public function pay(Request $request, Booking $booking)
    {
        $booking = $this->mine($booking);
        abort_unless($booking->status === 'pending', 403, 'Booking ini tidak dapat dibayar.');

        $data = $request->validate(['method' => ['required', 'in:'.implode(',', array_keys(Payment::METHODS))]], [
            'method.required' => 'Pilih metode pembayaran.',
        ]);

        $paidNow = $data['method'] !== 'venue';

        Payment::updateOrCreate(['booking_id' => $booking->id], [
            'method' => $data['method'],
            'amount' => $booking->total_price,
            'status' => $paidNow ? 'paid' : 'unpaid',
            'reference' => $paidNow ? 'PAY-'.Str::upper(Str::random(8)) : null,
            'paid_at' => $paidNow ? now() : null,
        ]);

        $booking->update(['status' => 'confirmed']);

        return redirect()->route('bookings.show', $booking)->with('success', $paidNow ? 'Pembayaran berhasil! Booking Anda terkonfirmasi.' : 'Booking terkonfirmasi. Bayar langsung di lokasi saat bermain.');
    }

    public function cancel(Booking $booking)
    {
        $booking = $this->mine($booking);

        if (! in_array($booking->status, ['pending', 'confirmed'], true)) {
            return back()->with('error', 'Booking ini tidak dapat dibatalkan.');
        }
        if ($booking->startsAt()->lt(now()->addHours(2))) {
            return back()->with('error', 'Pembatalan hanya dapat dilakukan minimal 2 jam sebelum jadwal main.');
        }

        $booking->update(['status' => 'cancelled']);
        if ($booking->payment?->status === 'paid') {
            $booking->payment->update(['status' => 'refunded']);
        }

        return redirect()->route('bookings.index')->with('success', 'Booking berhasil dibatalkan.');
    }

    public function review(Request $request, Booking $booking)
    {
        $booking = $this->mine($booking);

        if ($booking->status !== 'completed' || $booking->review) {
            return back()->with('error', 'Ulasan tidak dapat ditambahkan untuk booking ini.');
        }

        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:500'],
        ], [], ['rating' => 'penilaian', 'comment' => 'komentar']);

        Review::create($data + [
            'user_id' => $request->user()->id,
            'venue_id' => $booking->court->venue_id,
            'booking_id' => $booking->id,
        ]);

        return back()->with('success', 'Terima kasih atas ulasan Anda!');
    }
}
