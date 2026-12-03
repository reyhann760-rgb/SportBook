@extends('layouts.app')
@section('title', 'Tentang Kami')

@section('content')
<section class="max-w-[1000px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl sm:text-[32px] font-extrabold tracking-tight text-white">Tentang <span class="text-content-secondary font-bold">SportBook</span></h1>
    <p class="text-xs sm:text-sm text-content-secondary mt-1">Play · Book · Enjoy</p>
    <div class="glass-card rounded-[20px] p-8 mt-8 space-y-4 text-content-secondary leading-relaxed">
        <p>SportBook adalah marketplace booking lapangan olahraga yang menghubungkan pelanggan dengan banyak pemilik fasilitas olahraga dalam satu platform. Pelanggan dapat mencari tempat, membandingkan harga, melihat jadwal yang tersedia, dan memesan lapangan secara online.</p>
        <p>Bagi pemilik tempat olahraga, SportBook menyediakan dashboard untuk mengelola lapangan, harga, jadwal, reservasi, dan melihat statistik pendapatan secara real-time.</p>
    </div>
    <div class="grid sm:grid-cols-2 gap-4 mt-6">
        <div class="glass-card rounded-2xl p-6 text-center"><p class="text-4xl font-extrabold text-brand-primary tabular-nums">{{ $venueCount }}</p><p class="text-sm text-content-secondary mt-1">Tempat olahraga aktif</p></div>
        <div class="glass-card rounded-2xl p-6 text-center"><p class="text-4xl font-extrabold text-brand-primary tabular-nums">{{ $bookingCount }}</p><p class="text-sm text-content-secondary mt-1">Total reservasi</p></div>
    </div>
</section>
@endsection
