@extends('layouts.dashboard')
@section('title', 'Semua Reservasi')
@section('heading', 'Semua Reservasi')

@section('content')
<form method="GET" class="glass-card rounded-[20px] p-4 flex flex-wrap gap-3 items-end mb-6">
    <div class="flex-1 min-w-[200px]"><label class="sb-label">Cari kode / pelanggan</label><input name="q" value="{{ $filters['q'] ?? '' }}" class="sb-input"></div>
    <div><label class="sb-label">Status</label><select name="status" class="sb-select !w-44"><option value="">Semua</option>@foreach (['pending' => 'Menunggu Pembayaran', 'confirmed' => 'Terkonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $k => $l)<option value="{{ $k }}" @selected(($filters['status'] ?? '') === $k)>{{ $l }}</option>@endforeach</select></div>
    <div><label class="sb-label">Tanggal Main</label><input type="date" name="date" value="{{ $filters['date'] ?? '' }}" class="sb-input !w-44"></div>
    <button class="h-[44px] px-6 rounded-full liquid-btn-glass text-xs font-semibold text-white">Terapkan</button>
</form>

<form method="GET" action="{{ route('admin.report') }}" class="glass-card rounded-[20px] p-4 flex flex-wrap gap-3 items-end mb-6">
    <div class="flex items-center gap-2 mr-2"><i data-lucide="file-down" class="w-5 h-5 text-brand-primary"></i><span class="text-sm font-bold text-white">Laporan PDF Platform</span></div>
    <div><label class="sb-label">Dari</label><input type="date" name="from" value="{{ now()->startOfMonth()->toDateString() }}" class="sb-input !w-44"></div>
    <div><label class="sb-label">Sampai</label><input type="date" name="to" value="{{ now()->toDateString() }}" class="sb-input !w-44"></div>
    <button class="h-[44px] px-6 rounded-full liquid-btn-primary text-brand-onAccent text-xs font-bold">Unduh PDF</button>
</form>

<div class="glass-card rounded-[20px] p-2 sm:p-4 overflow-x-auto">
    <table class="sb-table">
        <thead><tr><th>Kode</th><th>Pelanggan</th><th>Tempat / Lapangan</th><th>Jadwal</th><th>Total</th><th>Bayar</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($bookings as $b)
            <tr>
                <td class="font-semibold text-white whitespace-nowrap">{{ $b->code }}</td>
                <td>{{ $b->user->name }}</td>
                <td>{{ $b->court->venue->name }}<br><span class="text-xs text-content-secondary">{{ $b->court->name }} · {{ $b->court->category->name }}</span></td>
                <td class="whitespace-nowrap">{{ $b->play_date->format('d M Y') }}<br><span class="text-xs text-content-secondary tabular-nums">{{ $b->timeLabel() }}</span></td>
                <td class="font-bold text-brand-primary tabular-nums whitespace-nowrap">{{ \App\Support\Rupiah::format($b->total_price) }}</td>
                <td>@include('partials.payment-badge', ['booking' => $b])</td>
                <td>@include('partials.status-badge', ['booking' => $b])</td>
            </tr>
        @empty
            <tr><td colspan="7" class="text-center text-content-secondary py-10">Tidak ada reservasi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $bookings->links() }}
@endsection
