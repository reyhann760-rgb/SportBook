<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Venue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VenueController extends Controller
{
    public function index(Request $request)
    {
        $venues = Venue::with('owner')->withCount('courts')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->query('status')))
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->query('q').'%'))
            ->latest()->paginate(10)->withQueryString();

        return view('admin.venues', ['venues' => $venues, 'filters' => $request->only(['status', 'q'])]);
    }

    public function updateStatus(Request $request, Venue $venue)
    {
        $status = $request->validate(['status' => ['required', 'in:active,pending,suspended']])['status'];
        $venue->update(['status' => $status]);

        return back()->with('success', $venue->name.' sekarang berstatus '.$status.'.');
    }

    public function destroy(Venue $venue)
    {
        if ($venue->image && ! str_starts_with($venue->image, 'http')) {
            Storage::disk('public')->delete($venue->image);
        }
        $venue->delete();

        return back()->with('success', 'Tempat olahraga dihapus.');
    }
}
