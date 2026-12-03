@extends('layouts.dashboard')
@section('title', 'Dashboard Pemilik')
@section('heading')
    Welcome Back, <span class="text-content-secondary font-bold">{{ explode(' ', auth()->user()->name)[0] }}</span>
@endsection
@section('subheading', 'Pantau performa tempat olahraga, lapangan, dan pendapatan Anda.')
@section('header_actions')
    <a href="{{ route('owner.venues.create') }}" class="h-10 px-5 rounded-full liquid-btn-primary text-brand-onAccent text-xs font-bold inline-flex items-center gap-1.5 active:scale-[0.98] transition-all">
        <i data-lucide="plus" class="w-4 h-4 stroke-[2.5]"></i>
        <span>Tambah Tempat</span>
    </a>
@endsection

@section('content')
{{-- TOP BENTO ROW: Featured Emerald Revenue Card + 4 Stat Cards --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6 items-stretch">
    <div class="lg:col-span-4 emerald-member-card rounded-[22px] p-6 text-brand-onAccent flex flex-col justify-between min-h-[185px]">
        <div class="absolute -right-8 -top-8 w-36 h-36 rounded-full bg-white/15 pointer-events-none"></div>
        <div class="absolute right-8 -bottom-12 w-32 h-32 rounded-full bg-black/10 pointer-events-none"></div>

        <div class="flex items-center justify-between relative z-10">
            <span class="text-base font-black italic tracking-wider text-brand-onAccent">PENDAPATAN MITRA</span>
            <i data-lucide="trending-up" class="w-5 h-5 text-brand-onAccent"></i>
        </div>

        <div class="my-3 relative z-10">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-onAccent/80 block">Pendapatan Bulan Ini</span>
            <div class="text-3xl font-extrabold tracking-tight text-brand-onAccent tabular-nums mt-1">
                {{ \App\Support\Rupiah::format($stats['month_revenue']) }}
            </div>
        </div>

        <div class="flex items-center justify-between text-xs font-bold text-brand-onAccent/90 relative z-10 tabular-nums">
            <span>{{ $stats['month_bookings'] }} BOOKING BULAN INI</span>
            <span>{{ now()->translatedFormat('M Y') }}</span>
        </div>
    </div>

    <div class="lg:col-span-8 grid grid-cols-2 sm:grid-cols-4 gap-4">
        @include('partials.stat-card', ['label' => 'Tempat Olahraga', 'value' => $stats['venues'], 'icon' => 'building-2'])
        @include('partials.stat-card', ['label' => 'Total Lapangan', 'value' => $stats['courts'], 'icon' => 'layout-grid'])
        @include('partials.stat-card', ['label' => 'Booking Bulan Ini', 'value' => $stats['month_bookings'], 'icon' => 'calendar-check'])
        @include('partials.stat-card', ['label' => 'Reservasi Aktif', 'value' => $stats['pending'], 'icon' => 'clock', 'hint' => 'Hari ini & mendatang'])
    </div>
</div>

{{-- CHARTS BENTO ROW --}}
<div class="grid lg:grid-cols-12 gap-6 mb-6">
    <div class="lg:col-span-8 glass-card rounded-[20px] p-6">
        <div class="flex items-center justify-between gap-3 mb-5">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl liquid-btn-glass border-brand-primary/30 flex items-center justify-center text-brand-primary">
                    <i data-lucide="bar-chart-2" class="w-4 h-4"></i>
                </div>
                <div>
                    <h2 class="text-base font-bold text-white">Pendapatan 14 Hari Terakhir</h2>
                    <p class="text-xs text-content-secondary">Dari pembayaran lunas</p>
                </div>
            </div>
            <a href="{{ route('owner.bookings.index') }}" aria-label="Detail Laporan" class="w-9 h-9 rounded-xl liquid-btn-glass text-white flex items-center justify-center hover:border-brand-primary/50 hover:text-brand-primary transition-all">
                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
            </a>
        </div>
        <div class="h-[260px]"><canvas id="revChart"></canvas></div>
    </div>

    <div class="lg:col-span-4 glass-card rounded-[20px] p-6">
        <div class="flex items-center gap-2.5 mb-5">
            <div class="w-9 h-9 rounded-xl liquid-btn-glass border-brand-primary/30 flex items-center justify-center text-brand-primary">
                <i data-lucide="pie-chart" class="w-4 h-4"></i>
            </div>
            <div>
                <h2 class="text-base font-bold text-white">Booking per Olahraga</h2>
                <p class="text-xs text-content-secondary">30 hari terakhir</p>
            </div>
        </div>
        <div class="h-[260px]"><canvas id="catChart"></canvas></div>
    </div>
</div>

{{-- RECENT RESERVATIONS CARD --}}
<div class="glass-card rounded-[20px] p-6">
    <div class="flex items-start justify-between mb-5">
        <div>
            <h2 class="text-base font-bold text-white">Reservasi Terbaru</h2>
            <p class="text-xs text-content-secondary mt-0.5">Daftar pemesanan lapangan terkini</p>
        </div>
        <a href="{{ route('owner.bookings.index') }}" aria-label="Kelola Semua" class="w-10 h-10 rounded-xl liquid-btn-glass text-white flex items-center justify-center hover:border-brand-primary/50 hover:text-brand-primary transition-all">
            <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="sb-table">
            <thead><tr><th>Kode</th><th>Pelanggan</th><th>Lapangan</th><th>Jadwal</th><th>Total</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($recent as $b)
                    <tr>
                        <td class="font-semibold text-white tabular-nums">{{ $b->code }}</td>
                        <td>
                            <div class="flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-full bg-brand-primary/15 border border-brand-primary/35 text-brand-primary font-extrabold text-[11px] flex items-center justify-center shrink-0">{{ strtoupper(substr($b->user->name, 0, 1)) }}</span>
                                <span>{{ $b->user->name }}</span>
                            </div>
                        </td>
                        <td>{{ $b->court->venue->name }}<br><span class="text-xs text-content-secondary">{{ $b->court->name }}</span></td>
                        <td class="whitespace-nowrap">{{ $b->play_date->format('d M Y') }}<br><span class="text-xs text-content-secondary tabular-nums">{{ $b->timeLabel() }}</span></td>
                        <td class="font-bold text-brand-primary tabular-nums">{{ \App\Support\Rupiah::format($b->total_price) }}</td>
                        <td>@include('partials.status-badge', ['booking' => $b])</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-content-secondary py-8">Belum ada reservasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
@include('partials.chart-js')
<script>
    sbLine('revChart', @json($revenueChart['labels']), @json($revenueChart['values']), 'Pendapatan', true);
    sbDonut('catChart', @json($categoryChart['labels']), @json($categoryChart['values']));
</script>
@endpush
