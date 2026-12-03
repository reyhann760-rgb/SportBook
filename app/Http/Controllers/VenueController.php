<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Court;
use App\Models\Venue;
use Illuminate\Http\Request;

class VenueController extends Controller
{
    public function index(Request $request)
    {
        $sort = $request->query('urut', 'rating');

        $query = Venue::active()
            ->with(['courts.category'])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->withMin('courts as min_price', 'price_per_hour')
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->query('q').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)->orWhere('address', 'like', $term)->orWhere('city', 'like', $term));
            })
            ->when($request->filled('city') && $request->query('city') !== 'all', fn ($q) => $q->where('city', $request->query('city')))
            ->when($request->filled('kategori'), fn ($q) => $q->whereHas('courts.category', fn ($c) => $c->where('slug', $request->query('kategori'))));

        match ($sort) {
            'termurah' => $query->orderBy('min_price'),
            'termahal' => $query->orderByDesc('min_price'),
            'terbaru' => $query->latest(),
            default => $query->orderByDesc('reviews_avg_rating'),
        };

        return view('public.venues', [
            'venues' => $query->paginate(9)->withQueryString(),
            'categories' => Category::orderBy('id')->get(),
            'cities' => Venue::active()->distinct()->orderBy('city')->pluck('city'),
            'filters' => $request->only(['q', 'city', 'kategori', 'urut']),
        ]);
    }

    public function show(Venue $venue)
    {
        abort_unless($venue->status === 'active' || auth()->user()?->isAdmin() || auth()->id() === $venue->owner_id, 404);

        $venue->load(['courts' => fn ($q) => $q->where('is_active', true)->with('category'), 'owner']);
        $reviews = $venue->reviews()->with('user')->latest()->take(8)->get();
        $avg = round((float) $venue->reviews()->avg('rating'), 1);

        return view('public.venue-show', compact('venue', 'reviews', 'avg'));
    }

    /** Ketersediaan slot per jam untuk satu lapangan pada tanggal tertentu (JSON). */
    public function slots(Request $request, Court $court)
    {
        $request->validate(['date' => ['required', 'date_format:Y-m-d']]);
        $date = $request->query('date');

        Booking::expireStale();
        $court->load('venue');
        $booked = $court->bookedHours($date);
        $isToday = $date === now()->toDateString();
        $nowHour = (int) now()->format('G');

        $hours = [];
        for ($h = $court->venue->open_hour; $h < $court->venue->close_hour; $h++) {
            $past = $date < now()->toDateString() || ($isToday && $h <= $nowHour);
            $hours[] = ['hour' => $h, 'available' => ! $past && ! in_array($h, $booked, true)];
        }

        return response()->json([
            'price' => $court->price_per_hour,
            'close_hour' => $court->venue->close_hour,
            'hours' => $hours,
        ]);
    }
}
