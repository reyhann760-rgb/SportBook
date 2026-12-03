<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Court;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class VenueController extends Controller
{
    private function own(Venue $venue): Venue
    {
        abort_unless($venue->owner_id === auth()->id(), 403);
        return $venue;
    }

    private function rules(bool $creating): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'city' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:200'],
            'phone' => ['nullable', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:1500'],
            'facilities' => ['nullable', 'string', 'max:255'],
            'open_hour' => ['required', 'integer', 'between:0,23'],
            'close_hour' => ['required', 'integer', 'between:1,24', 'gt:open_hour'],
            'image' => ['nullable', 'image', 'max:3072'],
        ];

        if ($creating) {
            $rules += [
                'court_name' => ['required', 'string', 'max:80'],
                'category_id' => ['required', 'exists:categories,id'],
                'price_per_hour' => ['required', 'integer', 'min:1000', 'max:10000000'],
            ];
        }

        return $rules;
    }

    private const NAMES = [
        'city' => 'kota', 'address' => 'alamat', 'phone' => 'telepon', 'description' => 'deskripsi',
        'facilities' => 'fasilitas', 'open_hour' => 'jam buka', 'close_hour' => 'jam tutup', 'image' => 'foto',
        'court_name' => 'nama lapangan', 'category_id' => 'kategori', 'price_per_hour' => 'harga per jam', 'name' => 'nama tempat',
    ];

    public function index()
    {
        $venues = auth()->user()->venues()->withCount('courts')->withAvg('reviews', 'rating')->latest()->get();
        return view('owner.venues.index', compact('venues'));
    }

    public function create()
    {
        return view('owner.venues.form', ['venue' => new Venue(['open_hour' => 8, 'close_hour' => 22]), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(true), [], self::NAMES);

        $venue = DB::transaction(function () use ($request, $data) {
            $venue = Venue::create([
                'owner_id' => $request->user()->id,
                'name' => $data['name'],
                'slug' => Venue::uniqueSlug($data['name']),
                'city' => $data['city'],
                'address' => $data['address'],
                'phone' => $data['phone'] ?? $request->user()->phone,
                'description' => $data['description'] ?? null,
                'facilities' => $data['facilities'] ?? null,
                'open_hour' => $data['open_hour'],
                'close_hour' => $data['close_hour'],
                'image' => $request->hasFile('image') ? $request->file('image')->store('venues', 'public') : null,
                'status' => 'pending',
            ]);

            Court::create([
                'venue_id' => $venue->id,
                'category_id' => $data['category_id'],
                'name' => $data['court_name'],
                'price_per_hour' => $data['price_per_hour'],
            ]);

            return $venue;
        });

        return redirect()->route('owner.venues.edit', $venue)->with('success', 'Tempat olahraga dibuat dan menunggu persetujuan administrator. Tambahkan lapangan lain di bawah ini.');
    }

    public function edit(Venue $venue)
    {
        $this->own($venue)->load('courts.category');
        return view('owner.venues.form', ['venue' => $venue, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(Request $request, Venue $venue)
    {
        $this->own($venue);
        $data = $request->validate($this->rules(false), [], self::NAMES);

        if ($request->hasFile('image')) {
            if ($venue->image && ! str_starts_with($venue->image, 'http')) {
                Storage::disk('public')->delete($venue->image);
            }
            $data['image'] = $request->file('image')->store('venues', 'public');
        } else {
            unset($data['image']);
        }

        if ($venue->name !== $data['name']) {
            $data['slug'] = Venue::uniqueSlug($data['name'], $venue->id);
        }

        $venue->update($data);

        return back()->with('success', 'Data tempat olahraga berhasil diperbarui.');
    }

    public function destroy(Venue $venue)
    {
        $this->own($venue);

        $hasActive = $venue->bookings()->whereIn('bookings.status', ['pending', 'confirmed'])->whereDate('play_date', '>=', now()->toDateString())->exists();
        if ($hasActive) {
            return back()->with('error', 'Tidak dapat menghapus: masih ada reservasi aktif di tempat ini.');
        }

        if ($venue->image && ! str_starts_with($venue->image, 'http')) {
            Storage::disk('public')->delete($venue->image);
        }
        $venue->delete();

        return redirect()->route('owner.venues.index')->with('success', 'Tempat olahraga dihapus.');
    }
}
