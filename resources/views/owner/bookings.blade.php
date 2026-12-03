@extends('layouts.dashboard')
@section('title', 'Reservasi')
@section('heading', 'Reservasi Masuk')

@section('content')
<form method="GET" class="glass-card rounded-[20px] p-4 flex flex-wrap gap-3 items-end mb-6">
    <div><label class="sb-label">Status</label><select name="status" class="sb-select !w-44"><option value="">Semua</option>@foreach (['pending' => 'Menunggu Pembayaran', 'confirmed' => 'Terkonfirmasi', 'completed' => 'Selesai', 'cancelled' => 'Dibatalkan'] as $k => $l)<option value="{{ $k }}" @selected(($filters['status'] ?? '') === $k)>{{ $l }}</option>@endforeach</select></div>
    <div><label class="sb-label">Tempat</label><select name="venue" class="sb-select !w-52"><option value="">Semua</option>@foreach ($venues as $v)<option value="{{ $v->id }}" @selected(($filters['venue'] ?? '') == $v->id)>{{ $v->name }}</option>@endforeach</select></div>
    <div><label class="sb-label">Tanggal Main</label><input type="date" name="date" value="{{ $filters['date'] ?? '' }}" class="sb-input !w-44"></div>
    <button class="h-[44px] px-6 rounded-full liquid-btn-glass text-xs font-semibold text-white">Terapkan</button>
    <a href="{{ route('owner.bookings.index') }}" class="h-[44px] px-4 inline-flex items-center text-xs font-semibold text-content-secondary hover:text-white">Reset</a>
</form>

<form method="GET" action="{{ route('owner.report') }}" class="glass-card rounded-[20px] p-4 flex flex-wrap gap-3 items-end mb-6">
    <div class="flex items-center gap-2 mr-2"><i data-lucide="file-down" class="w-5 h-5 text-brand-primary"></i><span class="text-sm font-bold text-white">Unduh Laporan PDF</span></div>
    <div><label class="sb-label">Dari</label><input type="date" name="from" value="{{ now()->startOfMonth()->toDateString() }}" class="sb-input !w-44"></div>
    <div><label class="sb-label">Sampai</label><input type="date" name="to" value="{{ now()->toDateString() }}" class="sb-input !w-44"></div>
    <button class="h-[44px] px-6 rounded-full liquid-btn-primary text-brand-onAccent text-xs font-bold">Unduh PDF</button>
</form>

<div class="glass-card rounded-[20px] p-2 sm:p-4 overflow-x-auto">
    <table class="sb-table">
        <thead><tr><th>Kode</th><th>Pelanggan</th><th>Lapangan</th><th>Jadwal</th><th>Total</th><th>Bayar</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
        @forelse ($bookings as $b)
            <tr>
                <td class="font-semibold text-white whitespace-nowrap">{{ $b->code }}</td>
                <td>{{ $b->user->name }}<br><span class="text-xs text-content-secondary">{{ $b->user->phone }}</span></td>
                <td>{{ $b->court->venue->name }}<br><span class="text-xs text-content-secondary">{{ $b->court->name }}</span></td>
                <td class="whitespace-nowrap">{{ $b->play_date->format('d M Y') }}<br><span class="text-xs text-content-secondary tabular-nums">{{ $b->timeLabel() }}</span></td>
                <td class="font-bold text-brand-primary tabular-nums whitespace-nowrap">{{ \App\Support\Rupiah::format($b->total_price) }}</td>
                <td>@include('partials.payment-badge', ['booking' => $b])</td>
                <td>@include('partials.status-badge', ['booking' => $b])</td>
                <td>
                    <div class="flex justify-end gap-1.5 flex-wrap">
                        @if ($b->status === 'pending')
                            <form method="POST" action="{{ route('owner.bookings.status', $b) }}">@csrf @method('PATCH')<input type="hidden" name="action" value="confirm"><button class="btn-sm liquid-btn-primary text-brand-onAccent">Konfirmasi</button></form>
                        @endif
                        @if ($b->status === 'confirmed')
                            <form method="POST" action="{{ route('owner.bookings.status', $b) }}">@csrf @method('PATCH')<input type="hidden" name="action" value="complete"><button class="btn-sm liquid-btn-primary text-brand-onAccent">Selesai</button></form>
                        @endif
                        @if ($b->status !== 'cancelled' && $b->payment?->status !== 'paid')
                            <form method="POST" action="{{ route('owner.bookings.paid', $b) }}">@csrf @method('PATCH')<button class="btn-sm liquid-btn-glass text-white">Tandai Lunas</button></form>
                        @endif
                        @if (in_array($b->status, ['pending', 'confirmed']))
                            <form method="POST" action="{{ route('owner.bookings.status', $b) }}" onsubmit="return confirm('Batalkan reservasi ini?')">@csrf @method('PATCH')<input type="hidden" name="action" value="cancel"><button class="btn-sm btn-danger">Batalkan</button></form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-content-secondary py-10">Tidak ada reservasi.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $bookings->links() }}
@endsection
