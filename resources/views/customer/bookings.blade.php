@extends('layouts.app')
@section('title', 'Riwayat Booking')

@section('content')
<section class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-[32px] font-extrabold tracking-tight text-white">Riwayat <span class="text-content-secondary font-bold">Booking</span></h1>
            <p class="text-xs sm:text-sm text-content-secondary mt-1">Semua reservasi lapangan yang pernah kamu buat.</p>
        </div>
        <a href="{{ route('venues.index') }}" class="h-10 px-5 rounded-full liquid-btn-primary text-brand-onAccent text-xs font-bold inline-flex items-center gap-1.5 self-start sm:self-auto">
            <i data-lucide="plus" class="w-4 h-4 stroke-[2.5]"></i>
            <span>Booking Baru</span>
        </a>
    </div>

    @include('customer._tabs')

    <div class="mb-6 overflow-x-auto no-scrollbar">
        <div class="inline-flex items-center p-1 rounded-full bg-white/[0.04] border border-white/[0.08]">
            @foreach ([null => 'Semua', 'pending' => 'Menunggu Pembayaran', 'confirmed' => 'Terkonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $k => $l)
                @php $on = ($status ?? null) == $k; @endphp
                <a href="{{ route('bookings.index', $k ? ['status' => $k] : []) }}" class="shrink-0 px-4 py-1.5 rounded-full text-xs transition-all {{ $on ? 'bg-white/[0.12] border border-white/20 font-bold text-white shadow-sm' : 'border border-transparent font-semibold text-content-secondary hover:text-white' }}">{{ $l }}</a>
            @endforeach
        </div>
    </div>

    <div class="glass-card rounded-[20px] p-5 sm:p-6">
        <div class="space-y-3">
            @forelse ($bookings as $b)
                @include('customer._booking-row', ['b' => $b])
            @empty
                <div class="py-14 text-center">
                    <p class="text-white font-semibold mb-1">Belum ada booking</p>
                    <p class="text-xs text-content-secondary mb-4">Mulai cari lapangan olahraga favoritmu sekarang.</p>
                    <a href="{{ route('venues.index') }}" class="inline-block px-5 py-2.5 rounded-full liquid-btn-primary text-brand-onAccent text-xs font-bold">Cari Lapangan</a>
                </div>
            @endforelse
        </div>
    </div>
    <div class="mt-6">{{ $bookings->links() }}</div>
</section>
@endsection
