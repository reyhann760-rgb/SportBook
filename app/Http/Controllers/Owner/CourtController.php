<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Court;
use App\Models\Venue;
use Illuminate\Http\Request;

class CourtController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:80'],
            'category_id' => ['required', 'exists:categories,id'],
            'price_per_hour' => ['required', 'integer', 'min:1000', 'max:10000000'],
        ];
    }

    private const NAMES = ['name' => 'nama lapangan', 'category_id' => 'kategori', 'price_per_hour' => 'harga per jam'];

    public function store(Request $request, Venue $venue)
    {
        abort_unless($venue->owner_id === $request->user()->id, 403);
        $data = $request->validate($this->rules(), [], self::NAMES);
        $venue->courts()->create($data);

        return back()->with('success', 'Lapangan ditambahkan.');
    }

    public function update(Request $request, Court $court)
    {
        abort_unless($court->venue->owner_id === $request->user()->id, 403);
        $data = $request->validate($this->rules() + ['is_active' => ['nullable', 'boolean']], [], self::NAMES);
        $data['is_active'] = $request->boolean('is_active');
        $court->update($data);

        return back()->with('success', 'Lapangan diperbarui.');
    }

    public function destroy(Request $request, Court $court)
    {
        abort_unless($court->venue->owner_id === $request->user()->id, 403);

        if ($court->bookings()->exists()) {
            $court->update(['is_active' => false]);
            return back()->with('success', 'Lapangan sudah memiliki riwayat reservasi sehingga hanya dinonaktifkan.');
        }

        $court->delete();
        return back()->with('success', 'Lapangan dihapus.');
    }
}
