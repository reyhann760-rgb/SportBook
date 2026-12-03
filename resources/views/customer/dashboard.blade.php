@extends('layouts.app')
@section('title', 'Akun Saya')

@section('content')
@php
    $firstName = explode(' ', auth()->user()->name)[0];
    $total = max(1, (int) $stats['total']);
    $pctUpcoming = min(92, max(18, round(($stats['upcoming'] / $total) * 100)));
    $pctCompleted = min(92, max(24, round(($stats['completed'] / $total) * 100)));
    $nextBooking = $upcoming->first();
@endphp
<section class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Subheader: Greeting & Floating Action Pills --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
        <div>
            <h1 class="text-2xl sm:text-[32px] font-extrabold tracking-tight text-white">
                Welcome Back, <span class="text-content-secondary font-bold">{{ $firstName }}</span>
            </h1>
            <p class="text-xs sm:text-sm text-content-secondary mt-1">Kelola reservasi lapangan dan pantau aktivitas olahragamu.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <div class="h-10 px-4 rounded-full liquid-btn-glass text-xs font-semibold text-gray-200 flex items-center gap-2">
                <i data-lucide="calendar" class="w-3.5 h-3.5 text-brand-primary"></i>
                <span>{{ now()->translatedFormat('d M Y') }}</span>
            </div>
            <a href="{{ route('venues.index') }}" class="h-10 px-5 rounded-full liquid-btn-primary text-brand-onAccent text-xs font-bold inline-flex items-center gap-1.5 active:scale-[0.98] transition-all">
                <i data-lucide="plus" class="w-4 h-4 stroke-[2.5]"></i>
                <span>Booking Baru</span>
            </a>
        </div>
    </div>

    @include('customer._tabs')

    {{-- 3-COLUMN ASYMMETRIC BENTO GRID --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

        {{-- COLUMN 1 (LEFT — 4 Columns): Summary, Emerald Member Card & Upcoming Stat --}}
        <div class="lg:col-span-4 flex flex-col gap-6">

            {{-- Card 1: Sesi Selesai --}}
            <div class="glass-card rounded-[20px] p-5 flex items-center justify-between transition-all">
                <div>
                    <h2 class="text-base font-bold text-white">Aktivitas Olahraga</h2>
                    <p class="text-xs text-content-secondary mt-0.5 tabular-nums">{{ $stats['completed'] }} sesi selesai dari {{ $stats['total'] }} reservasi</p>
                </div>
                <a href="{{ route('bookings.index', ['status' => 'completed']) }}" aria-label="Lihat Sesi Selesai" class="w-10 h-10 rounded-xl liquid-btn-glass text-white flex items-center justify-center hover:border-brand-primary/50 hover:text-brand-primary transition-all">
                    <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                </a>
            </div>

            {{-- Card 2: Featured Emerald Member Card --}}
            <div class="emerald-member-card rounded-[22px] p-6 text-brand-onAccent flex flex-col justify-between min-h-[205px]">
                <div class="absolute -right-8 -top-8 w-36 h-36 rounded-full bg-white/15 pointer-events-none"></div>
                <div class="absolute right-8 -bottom-12 w-32 h-32 rounded-full bg-black/10 pointer-events-none"></div>

                <div class="flex items-center justify-between relative z-10">
                    <span class="text-lg font-black italic tracking-wider text-brand-onAccent">SPORTBOOK</span>
                    <i data-lucide="wifi" class="w-5 h-5 text-brand-onAccent rotate-90"></i>
                </div>

                <div class="my-4 relative z-10">
                    <span class="text-xs font-bold uppercase tracking-wider text-brand-onAccent/80 block">Total Pengeluaran</span>
                    <div class="text-3xl font-extrabold tracking-tight text-brand-onAccent tabular-nums mt-1">
                        {{ \App\Support\Rupiah::format($stats['spent']) }}
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs font-bold text-brand-onAccent/90 relative z-10 tabular-nums">
                    <span class="truncate max-w-[180px]">{{ strtoupper(auth()->user()->name) }}</span>
                    <span>MEMBER AKTIF</span>
                </div>
            </div>

            {{-- Card 3: Jadwal Akan Datang --}}
            <div class="glass-card rounded-[20px] p-5 transition-all">
                <span class="text-xs font-semibold text-content-secondary block">Jadwal Akan Datang</span>
                <div class="flex items-center justify-between mt-2">
                    <span class="text-2xl font-extrabold text-white tabular-nums">{{ $stats['upcoming'] }} Sesi</span>
                    <a href="{{ route('bookings.index', ['status' => 'confirmed']) }}" class="px-3 py-1 rounded-full bg-brand-primary text-brand-onAccent text-xs font-extrabold tabular-nums shadow-[0_0_14px_rgba(46,229,125,0.4)]">
                        Lihat Jadwal
                    </a>
                </div>
            </div>
        </div>

        {{-- COLUMN 2 (CENTER — 5 Columns): Activity Chart & Booking History --}}
        <div class="lg:col-span-5 flex flex-col gap-6">

            {{-- Center Top Card: Ringkasan Intensitas Bermain --}}
            <div class="glass-card rounded-[20px] p-6 transition-all">
                <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-xl liquid-btn-glass border-brand-primary/30 flex items-center justify-center text-brand-primary">
                            <i data-lucide="bar-chart-2" class="w-4 h-4"></i>
                        </div>
                        <h2 class="text-base font-bold text-white">Ringkasan Reservasi</h2>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-white/[0.06] border border-white/10 text-[11px] font-semibold text-content-secondary">Statistik Akun</span>
                </div>

                <div class="relative pt-4 pb-1">
                    <div class="grid grid-cols-4 gap-4 items-end h-44 border-b border-white/[0.08] pb-2">
                        <div class="flex flex-col items-center h-full justify-end">
                            <div class="w-full max-w-[42px] h-[38%] rounded-t-full rounded-b-lg bar-striped-glass transition-all"></div>
                        </div>
                        <div class="flex flex-col items-center h-full justify-end">
                            <div class="w-full max-w-[42px] rounded-t-full rounded-b-lg bar-striped-glass transition-all" style="height: {{ $pctUpcoming }}%"></div>
                        </div>
                        <div class="flex flex-col items-center h-full justify-end relative">
                            <span class="mb-2 px-2.5 py-0.5 rounded-full bg-brand-primary text-brand-onAccent text-[10px] font-extrabold tabular-nums shadow-[0_0_12px_rgba(46,229,125,0.5)]">
                                {{ $stats['total'] }} Total
                            </span>
                            <div class="w-full max-w-[42px] h-[82%] rounded-t-full rounded-b-lg liquid-btn-primary relative flex justify-center">
                                <span class="w-2.5 h-2.5 rounded-full bg-white border-2 border-brand-primary mt-1.5 shadow"></span>
                            </div>
                        </div>
                        <div class="flex flex-col items-center h-full justify-end">
                            <div class="w-full max-w-[42px] rounded-t-full rounded-b-lg bar-striped-glass transition-all" style="height: {{ $pctCompleted }}%"></div>
                        </div>
                    </div>

                    <div class="grid grid-cols-4 gap-4 text-center mt-2.5 text-[11px] font-semibold text-content-secondary">
                        <span>MINGGU</span>
                        <span>AKAN DATANG</span>
                        <span class="text-brand-primary font-extrabold">SEMUA</span>
                        <span>SELESAI</span>
                    </div>
                </div>
            </div>

            {{-- Center Bottom Card: Aktivitas & Riwayat Booking Terbaru --}}
            <div class="glass-card rounded-[20px] p-6 transition-all">
                <div class="flex items-start justify-between mb-5">
                    <div>
                        <h2 class="text-base font-bold text-white">Riwayat Booking Lapangan</h2>
                        <p class="text-xs text-content-secondary mt-0.5">Transaksi pemesanan arena terbaru</p>
                    </div>
                    <a href="{{ route('bookings.index') }}" aria-label="Lihat Semua Riwayat" class="w-10 h-10 rounded-xl liquid-btn-glass text-white flex items-center justify-center hover:border-brand-primary/50 hover:text-brand-primary transition-all">
                        <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                    </a>
                </div>

                <div class="divide-y divide-white/[0.08]">
                    @forelse ($recent as $b)
                        <a href="{{ route('bookings.show', $b) }}" class="py-3.5 first:pt-0 last:pb-0 flex items-center justify-between gap-3 group hover:bg-white/[0.02] -mx-2 px-2 rounded-xl transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 rounded-xl bg-brand-primary/10 border border-brand-primary/25 text-brand-primary flex items-center justify-center shrink-0">
                                    @include('partials.sport-icon', ['icon' => $b->court->category->icon ?? 'other', 'size' => 'w-5 h-5'])
                                </div>
                                <div class="min-w-0">
                                    <p class="text-xs sm:text-sm font-bold text-white truncate group-hover:text-brand-primary transition-colors">{{ $b->court->venue->name }}</p>
                                    <span class="text-[11px] font-semibold text-content-secondary">{{ $b->court->category->name ?? 'Olahraga' }} • {{ $b->court->name }}</span>
                                </div>
                            </div>
                            <div class="hidden sm:block text-xs text-content-secondary tabular-nums whitespace-nowrap">{{ $b->play_date->format('d M Y') }}</div>
                            <div class="shrink-0">@include('partials.status-badge', ['booking' => $b])</div>
                            <div class="text-xs sm:text-sm font-bold text-white tabular-nums whitespace-nowrap">{{ \App\Support\Rupiah::format($b->total_price) }}</div>
                        </a>
                    @empty
                        <div class="py-8 text-center">
                            <p class="text-sm text-content-secondary mb-3">Belum ada aktivitas booking.</p>
                            <a href="{{ route('venues.index') }}" class="px-5 py-2 rounded-full liquid-btn-primary text-brand-onAccent text-xs font-bold inline-block">Cari Lapangan</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- COLUMN 3 (RIGHT — 3 Columns): Total Booking Sparkline & Next Schedule --}}
        <div class="lg:col-span-3 flex flex-col gap-6">

            {{-- Right Top Card: Total Booking & Sparkline --}}
            <div class="glass-card rounded-[20px] p-5 transition-all">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="text-base font-bold text-white">Total Booking</h2>
                        <p class="text-xs text-content-secondary mt-0.5">Akumulasi reservasi</p>
                    </div>
                    <a href="{{ route('bookings.index') }}" aria-label="Detail Booking" class="w-9 h-9 rounded-xl liquid-btn-glass text-white flex items-center justify-center hover:border-brand-primary/50 hover:text-brand-primary transition-all">
                        <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
                    </a>
                </div>

                <div class="text-center my-5">
                    <span class="text-xs text-content-secondary block">Total Transaksi</span>
                    <div class="text-3xl font-extrabold text-white tabular-nums mt-1">{{ $stats['total'] }} Sesi</div>
                </div>

                <div class="w-full h-24 my-2">
                    <svg class="w-full h-full overflow-visible" viewBox="0 0 240 80" fill="none">
                        <defs>
                            <linearGradient id="spark_fill" x1="0" y1="0" x2="0" y2="80" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#2EE57D" stop-opacity="0.32"/>
                                <stop offset="100%" stop-color="#2EE57D" stop-opacity="0"/>
                            </linearGradient>
                        </defs>
                        <path d="M0 68 C 25 65, 35 72, 55 55 C 75 38, 85 60, 105 46 C 125 32, 140 52, 165 30 C 185 15, 210 35, 240 8 L 240 80 L 0 80 Z" fill="url(#spark_fill)"/>
                        <path d="M0 68 C 25 65, 35 72, 55 55 C 75 38, 85 60, 105 46 C 125 32, 140 52, 165 30 C 185 15, 210 35, 240 8" stroke="#2EE57D" stroke-width="2.5" stroke-linecap="round"/>
                    </svg>
                </div>

                <div class="grid grid-cols-2 gap-2.5 mt-4">
                    <a href="{{ route('venues.index') }}" class="h-10 rounded-full liquid-btn-primary text-brand-onAccent text-xs font-bold flex items-center justify-center gap-1">
                        <span>Pesan</span>
                        <i data-lucide="arrow-up-right" class="w-3.5 h-3.5"></i>
                    </a>
                    <a href="{{ route('bookings.index') }}" class="h-10 rounded-full liquid-btn-glass text-white text-xs font-semibold flex items-center justify-center gap-1">
                        <span>Riwayat</span>
                        <i data-lucide="calendar-check" class="w-3.5 h-3.5 text-brand-primary"></i>
                    </a>
                </div>
            </div>

            {{-- Right Bottom Card: Jadwal Main Terdekat --}}
            <div class="glass-card rounded-[20px] p-5 transition-all">
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <h3 class="text-sm font-bold text-white">Jadwal Terdekat</h3>
                        <p class="text-[11px] text-content-secondary">
                            {{ $nextBooking ? $nextBooking->play_date->translatedFormat('d M Y').' • '.$nextBooking->timeLabel() : 'Belum ada jadwal' }}
                        </p>
                    </div>
                    @if ($nextBooking)
                        <a href="{{ route('bookings.show', $nextBooking) }}" class="text-xs font-bold text-brand-primary hover:underline">Detail</a>
                    @endif
                </div>

                @if ($nextBooking)
                    <a href="{{ route('bookings.show', $nextBooking) }}" class="p-3.5 rounded-xl bg-white/[0.04] border border-white/10 hover:border-brand-primary/40 flex items-center justify-between gap-2 transition-all">
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-white truncate">{{ $nextBooking->court->venue->name }}</p>
                            <span class="text-[11px] text-content-secondary truncate block">{{ $nextBooking->court->name }} • {{ $nextBooking->court->venue->city }}</span>
                        </div>
                        <span class="w-2 h-2 rounded-full bg-brand-primary animate-pulse shadow-[0_0_8px_#2EE57D] shrink-0"></span>
                    </a>
                @else
                    <div class="p-4 rounded-xl bg-white/[0.04] border border-white/10 text-center">
                        <p class="text-xs text-content-secondary mb-2">Belum ada jadwal bermain mendatang.</p>
                        <a href="{{ route('venues.index') }}" class="text-xs font-bold text-brand-primary hover:underline">Cari lapangan sekarang →</a>
                    </div>
                @endif
            </div>

        </div>
    </div>
</section>
@endsection
