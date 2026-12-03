<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Venue;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('id')->get();
        $active = $categories->firstWhere('slug', $request->query('kategori')); // null = tampilkan semua kategori

        $venues = Venue::active()
            ->with(['courts.category'])
            ->withAvg('reviews', 'rating')
            ->withMin('courts as min_price', 'price_per_hour')
            ->when($active, fn ($q) => $q->whereHas('courts', fn ($c) => $c->where('category_id', $active->id)))
            ->orderByDesc('reviews_avg_rating')
            ->take(12)
            ->get();

        $cities = Venue::active()->distinct()->orderBy('city')->pluck('city');

        return view('public.home', compact('categories', 'active', 'venues', 'cities'));
    }
}
