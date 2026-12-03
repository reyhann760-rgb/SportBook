@extends('layouts.dashboard')
@section('title', 'Dashboard Admin')
@section('heading')
    Dashboard <span class="text-content-secondary font-bold">Administrator</span>
@endsection
@section('subheading', 'Ringkasan aktivitas platform, mitra, dan transaksi keseluruhan.')
@section('header_actions')
    <a href="{{ route('admin.bookings.index') }}" class="h-10 px-5 rounded-full liquid-btn-primary text-brand-onAccent text-xs font-bold inline-flex items-center gap-1.5 active:scale-[0.98] transition-all">
        <i data-lucide="calendar-check" class="w-4 h-4"></i>
        <span>Semua Reservasi</span>
    </a>
@endsection

@section('content')
{{-- TOP BENTO ROW: Featured Emerald Transaction Card + 4 Stat Cards --}}
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mb-6 items-stretch">
    <div class="lg:col-span-4 emerald-member-card rounded-[22px] p-6 text-brand-onAccent flex flex-col justify-between min-h-[185px]">
        <div class="absolute -right-8 -top-8 w-36 h-36 rounded-full bg-white/15 pointer-events-none"></div>
        <div class="absolute right-8 -bottom-12 w-32 h-32 rounded-full bg-black/10 pointer-events-none"></div>

        <div class="flex items-center justify-between relative z-10">
            <span class="text-base font-black italic tracking-wider text-brand-onAccent">PLATFORM REVENUE</span>
            <i data-lucide="wallet" class="w-5 h-5 text-brand-onAccent"></i>
        </div>

        <div class="my-3 relative z-10">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-onAccent/80 block">Total Transaksi</span>
            <div class="text-3xl font-extrabold tracking-tight text-brand-onAccent tabular-nums mt-1">
                {{ \App\Support\Rupiah::format($stats['revenue']) }}
            </div>
        </div>

        <div class="flex items-center justify-between text-xs font-bold text-brand-onAccent/90 relative z-10 tabular-nums">
            <span>BULAN INI: {{ \App\Support\Rupiah::format($stats['month_revenue']) }}</span>
            <span>ADMIN</span>
        </div>
    </div>

    <div class="lg:col-span-8 grid grid-cols-2 sm:grid-cols-4 gap-4">
        @include('partials.stat-card', ['label' => 'Pemilik Lapangan', 'value' => $stats['owners'], 'icon' => 'briefcase'])
        @include('partials.stat-card', ['label' => 'Pelanggan', 'value' => $stats['customers'], 'icon' => 'users'])
        @include('partials.stat-card', ['label' => 'Tempat Aktif', 'value' => $stats['venues'], 'icon' => 'building-2'])
        @include('partials.stat-card', ['label' => 'Total Reservasi', 'value' => $stats['bookings'], 'icon' => 'calendar-check'])
    </div>
</div>

{{-- CHARTS BENTO ROW --}}
<div class="grid lg:grid-cols-12 gap-6 mb-6">
    <div class="lg:col-span-8 glass-card rounded-[20px] p-6">
        <div class="flex items-center gap-2.5 mb-4">
            <div class="w-9 h-9 rounded-xl liquid-btn-glass border-brand-primary/30 flex items-center justify-center text-brand-primary">
                <i data-lucide="bar-chart-2" class="w-4 h-4"></i>
            </div>
            <div>
                <h2 class="text-base font-bold text-white">Reservasi 14 Hari Terakhir</h2>
                <p class="text-xs text-content-secondary">Tidak termasuk yang dibatalkan</p>
            </div>
        </div>
        <div class="h-[240px]"><canvas id="bookChart"></canvas></div>
    </div>

    <div class="lg:col-span-4 glass-card rounded-[20px] p-6">
        <div class="flex items-center gap-2.5 mb-4">
            <div class="w-9 h-9 rounded-xl liquid-btn-glass border-brand-primary/30 flex items-center justify-center text-brand-primary">
                <i data-lucide="pie-chart" class="w-4 h-4"></i>
            </div>
            <div>
                <h2 class="text-base font-bold text-white">Olahraga Terpopuler</h2>
                <p class="text-xs text-content-secondary">30 hari terakhir</p>
            </div>
        </div>
        <div class="h-[240px]"><canvas id="catChart"></canvas></div>
    </div>
</div>

<div class="glass-card rounded-[20px] p-6 mb-6">
    <div class="flex items-center gap-2.5 mb-3">
        <div class="w-9 h-9 rounded-xl liquid-btn-glass border-brand-primary/30 flex items-center justify-center text-brand-primary">
            <i data-lucide="trending-up" class="w-4 h-4"></i>
        </div>
        <h2 class="text-base font-bold text-white">Pendapatan Platform 14 Hari</h2>
    </div>
    <div class="h-[220px] mt-3"><canvas id="revChart"></canvas></div>
</div>

{{-- BOTTOM BENTO ROW: Pending Approvals & Recent Reservations --}}
<div class="grid lg:grid-cols-2 gap-6">
    <div class="glass-card rounded-[20px] p-6">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-bold text-white">Menunggu Persetujuan <span class="badge badge-yellow ml-1">{{ $pendingVenues->count() }}</span></h2>
            <a href="{{ route('admin.venues.index', ['status' => 'pending']) }}" aria-label="Lihat Semua" class="w-9 h-9 rounded-xl liquid-btn-glass text-white flex items-center justify-center hover:border-brand-primary/50 hover:text-brand-primary transition-all">
                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
            </a>
        </div>
        <div class="space-y-3">
            @forelse ($pendingVenues as $v)
                <div class="flex items-center justify-between gap-3 p-4 rounded-2xl bg-white/[0.04] border border-white/10">
                    <div class="min-w-0"><p class="text-sm font-bold text-white truncate">{{ $v->name }}</p><p class="text-xs text-content-secondary truncate">{{ $v->city }} · {{ $v->owner->name }}</p></div>
                    <form method="POST" action="{{ route('admin.venues.status', $v) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="active"><button class="btn-sm liquid-btn-primary text-brand-onAccent">Setujui</button></form>
                </div>
            @empty
                <p class="text-sm text-content-secondary py-6 text-center">Tidak ada permintaan baru.</p>
            @endforelse
        </div>
    </div>

    <div class="glass-card rounded-[20px] p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="text-base font-bold text-white">Reservasi Terbaru</h2>
                <p class="text-xs text-content-secondary mt-0.5">Aktivitas pemesanan lintas arena</p>
            </div>
            <a href="{{ route('admin.bookings.index') }}" aria-label="Lihat Semua" class="w-9 h-9 rounded-xl liquid-btn-glass text-white flex items-center justify-center hover:border-brand-primary/50 hover:text-brand-primary transition-all">
                <i data-lucide="arrow-up-right" class="w-4 h-4"></i>
            </a>
        </div>
        <div class="divide-y divide-white/[0.08]">
            @foreach ($recent as $b)
                <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-3 text-sm">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-8 h-8 rounded-full bg-brand-primary/15 border border-brand-primary/35 text-brand-primary font-extrabold text-xs flex items-center justify-center shrink-0">{{ strtoupper(substr($b->user->name, 0, 1)) }}</span>
                        <div class="min-w-0"><p class="font-semibold text-white truncate">{{ $b->court->venue->name }}</p><p class="text-xs text-content-secondary">{{ $b->user->name }} · {{ $b->play_date->format('d M') }}</p></div>
                    </div>
                    @include('partials.status-badge', ['booking' => $b])
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@push('scripts')
@include('partials.chart-js')
<script>
    sbBar('bookChart', @json($bookingChart['labels']), @json($bookingChart['values']), 'Booking');
    sbDonut('catChart', @json($categoryChart['labels']), @json($categoryChart['values']));
    sbLine('revChart', @json($revenueChart['labels']), @json($revenueChart['values']), 'Pendapatan', true);
</script>
@endpush
