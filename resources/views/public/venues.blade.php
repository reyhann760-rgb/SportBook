@extends('layouts.app')
@section('title', 'Cari Lapangan')

@section('content')
<section class="relative max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-7">
        <h1 class="text-2xl sm:text-[32px] font-extrabold tracking-tight text-white">Cari <span class="text-content-secondary font-bold">Lapangan</span></h1>
        <p class="text-xs sm:text-sm text-content-secondary mt-1">Temukan tempat olahraga yang cocok untuk kamu.</p>
    </div>

    <form method="GET" class="liquid-floating-pill rounded-2xl md:rounded-full p-2 md:pl-5 flex flex-col md:flex-row items-stretch md:items-center gap-2 md:gap-0 mb-6">
        <div class="flex items-center gap-3 flex-1 px-2 py-2 md:py-0">
            <i data-lucide="search" class="w-4 h-4 text-content-secondary"></i>
            <input name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Cari nama, alamat, atau kota..." class="w-full bg-transparent text-sm text-white placeholder-content-muted focus:outline-none">
        </div>
        <div class="hidden md:block w-px h-6 bg-white/[0.12] mx-3"></div>
        <select name="city" class="bg-transparent text-sm text-white px-3 py-2.5 focus:outline-none min-w-[140px]">
            <option value="all" class="bg-surface-1">Semua Lokasi</option>
            @foreach ($cities as $city) <option value="{{ $city }}" @selected(($filters['city'] ?? '') === $city) class="bg-surface-1">{{ $city }}</option> @endforeach
        </select>
        <div class="hidden md:block w-px h-6 bg-white/[0.12] mx-3"></div>
        <select name="urut" class="bg-transparent text-sm text-white px-3 py-2.5 focus:outline-none min-w-[150px]">
            @foreach (['rating' => 'Rating Tertinggi', 'termurah' => 'Harga Termurah', 'termahal' => 'Harga Termahal', 'terbaru' => 'Terbaru'] as $k => $l)
                <option value="{{ $k }}" @selected(($filters['urut'] ?? 'rating') === $k) class="bg-surface-1">{{ $l }}</option>
            @endforeach
        </select>
        @if (! empty($filters['kategori'])) <input type="hidden" name="kategori" value="{{ $filters['kategori'] }}"> @endif
        <button class="h-[44px] px-6 rounded-full liquid-btn-primary text-brand-onAccent text-sm font-bold inline-flex items-center justify-center gap-2">Cari <i data-lucide="arrow-right" class="w-4 h-4"></i></button>
    </form>

    <div class="flex gap-2 overflow-x-auto no-scrollbar mb-8 pb-1">
        <a href="{{ route('venues.index', array_filter(['q' => $filters['q'] ?? null, 'city' => $filters['city'] ?? null])) }}" class="shrink-0 px-4 h-9 rounded-full text-xs font-semibold inline-flex items-center {{ empty($filters['kategori']) ? 'tab-active-fill text-brand-primary' : 'liquid-btn-glass text-content-secondary' }}">Semua</a>
        @foreach ($categories as $c)
            <a href="{{ route('venues.index', array_filter(['q' => $filters['q'] ?? null, 'city' => $filters['city'] ?? null, 'kategori' => $c->slug])) }}" class="shrink-0 px-4 h-9 rounded-full text-xs font-semibold inline-flex items-center gap-2 {{ ($filters['kategori'] ?? '') === $c->slug ? 'tab-active-fill text-brand-primary' : 'liquid-btn-glass text-content-secondary hover:text-white' }}">
                @include('partials.sport-icon', ['icon' => $c->icon, 'size' => 'w-4 h-4']) {{ $c->name }}
            </a>
        @endforeach
    </div>

    <p class="text-xs text-content-secondary mb-4">{{ $venues->total() }} tempat olahraga ditemukan</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($venues as $venue)
            @include('partials.venue-card', ['venue' => $venue])
        @empty
            <div class="col-span-full py-14 text-center glass-card rounded-2xl">
                <p class="text-white font-semibold mb-1">Lapangan tidak ditemukan</p>
                <p class="text-xs text-content-secondary mb-4">Coba ubah kata kunci pencarian atau pilih kategori lainnya.</p>
                <a href="{{ route('venues.index') }}" class="px-5 py-2.5 rounded-full liquid-btn-primary text-brand-onAccent text-xs font-bold inline-block">Tampilkan Semua</a>
            </div>
        @endforelse
    </div>

    {{ $venues->links() }}
</section>
@endsection
