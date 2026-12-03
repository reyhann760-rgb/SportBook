@extends('layouts.app')
@section('title', 'Pembayaran')

@section('content')
@php
    $paymentGroups = [
        'Transfer Bank' => ['bca_va', 'mandiri_va'],
        'E-Wallet' => ['gopay', 'ovo'],
        'QR' => ['qris'],
        'Bayar di Tempat' => ['venue'],
    ];
    $paymentIcons = [
        'bca_va' => 'landmark',
        'mandiri_va' => 'landmark',
        'gopay' => 'wallet',
        'ovo' => 'wallet',
        'qris' => 'qr-code',
        'venue' => 'map-pin',
    ];
    $remainingSeconds = max(0, $booking->created_at->copy()->addMinutes(60)->timestamp - now()->timestamp);
@endphp

<section class="max-w-[860px] mx-auto px-4 sm:px-6 py-8 sm:py-9">
    <header class="mb-6">
        <span class="block w-5 h-0.5 rounded-full bg-brand-primary mb-2.5" aria-hidden="true"></span>
        <h1 class="text-2xl font-extrabold text-white">Pembayaran Reservasi</h1>
        <p class="text-xs text-content-secondary mt-1">Selesaikan pembayaran sebelum waktu habis agar slot Anda tidak dilepas.</p>
    </header>

    <div class="grid md:grid-cols-[minmax(0,1.45fr)_minmax(280px,0.9fr)] gap-4 items-start">
        <form method="POST" action="{{ route('bookings.pay.store', $booking) }}" class="glass-card rounded-2xl p-4 sm:p-5">
            @csrf
            <h2 class="sr-only">Pilih metode pembayaran</h2>

            @foreach ($paymentGroups as $groupTitle => $groupMethods)
                @php($availableMethods = array_intersect_key($methods, array_flip($groupMethods)))
                @if (count($availableMethods))
                    <fieldset class="{{ $loop->first ? '' : 'mt-4' }}">
                        <legend class="text-[10px] font-bold uppercase tracking-wider text-content-muted mb-2">{{ $groupTitle }}</legend>
                        <div class="grid sm:grid-cols-2 gap-2">
                            @foreach ($availableMethods as $key => $label)
                                <label class="block min-w-0 cursor-pointer">
                                    <input type="radio" name="method" value="{{ $key }}" class="pay-radio sr-only" @checked(old('method') === $key)>
                                    <span class="pay-card flex min-h-11 items-center gap-2.5 rounded-xl border border-white/10 bg-white/[0.035] px-3 transition-all">
                                        <i data-lucide="{{ $paymentIcons[$key] }}" class="w-4 h-4 shrink-0 text-brand-primary" aria-hidden="true"></i>
                                        <span class="min-w-0 flex-1 text-xs font-semibold text-white">{{ $label }}</span>
                                        <i data-lucide="check" class="pay-check w-3.5 h-3.5 shrink-0 text-brand-primary" aria-hidden="true"></i>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </fieldset>
                @endif
            @endforeach

            @error('method')<p class="sb-error mt-3">{{ $message }}</p>@enderror
            <button type="submit" class="w-full h-11 mt-5 rounded-xl liquid-btn-primary text-brand-onAccent text-xs font-bold inline-flex items-center justify-center gap-2">
                <i data-lucide="lock-keyhole" class="w-4 h-4" aria-hidden="true"></i>
                Bayar {{ \App\Support\Rupiah::format($booking->total_price) }}
            </button>
            <p class="text-[10px] text-content-muted text-center mt-3">Pembayaran simulasi untuk demo; tidak ada transaksi uang sungguhan.</p>
        </form>

        <aside class="glass-card rounded-2xl p-4 sm:p-5">
            <div class="flex items-center justify-between rounded-lg border border-yellow-400/25 bg-yellow-400/[0.08] px-3 py-2.5 mb-4">
                <span class="text-[10px] font-semibold text-yellow-100">Sisa waktu</span>
                <span data-countdown="{{ $remainingSeconds }}" class="text-sm font-extrabold tabular-nums text-yellow-300">--:--</span>
            </div>

            <p class="text-[9px] font-bold tracking-wide text-brand-primary">{{ $booking->code }}</p>
            <h2 class="text-sm font-bold text-white mt-1">{{ $booking->court->venue->name }}</h2>
            <p class="text-xs text-content-secondary mt-0.5">{{ $booking->court->category->name }}</p>

            <dl class="mt-3 space-y-2 text-xs">
                <div class="flex justify-between gap-3"><dt class="text-content-secondary">Lapangan</dt><dd class="text-right font-semibold text-white">{{ $booking->court->name }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-content-secondary">Tanggal</dt><dd class="text-right font-semibold text-white">{{ $booking->play_date->translatedFormat('d M Y') }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-content-secondary">Jam</dt><dd class="text-right font-semibold tabular-nums text-white">{{ $booking->timeLabel() }}</dd></div>
                <div class="flex justify-between gap-3"><dt class="text-content-secondary">Durasi</dt><dd class="text-right font-semibold text-white">{{ $booking->end_hour - $booking->start_hour }} jam</dd></div>
            </dl>

            <div class="flex items-end justify-between border-t border-white/10 mt-3 pt-3">
                <span class="text-xs text-content-secondary">Total</span>
                <span class="text-lg font-extrabold tabular-nums text-brand-primary">{{ \App\Support\Rupiah::format($booking->total_price) }}</span>
            </div>

            <form method="POST" action="{{ route('bookings.cancel', $booking) }}" class="mt-3" onsubmit="return confirm('Batalkan booking ini?')">
                @csrf
                <button type="submit" class="w-full h-9 rounded-full border border-red-300/30 bg-red-400/[0.08] text-[10px] font-semibold text-red-200 hover:bg-red-400/[0.14] transition-colors inline-flex items-center justify-center gap-1.5">
                    <i data-lucide="x-circle" class="w-3.5 h-3.5" aria-hidden="true"></i>
                    Batalkan Booking
                </button>
            </form>
        </aside>
    </div>
</section>

@push('scripts')
<script>
    document.querySelectorAll('[data-countdown]').forEach((timer) => {
        let remaining = Number(timer.dataset.countdown);
        const updateTimer = () => {
            const minutes = Math.floor(remaining / 60).toString().padStart(2, '0');
            const seconds = (remaining % 60).toString().padStart(2, '0');
            timer.textContent = `${minutes}:${seconds}`;
            if (remaining > 0) remaining -= 1;
        };
        updateTimer();
        window.setInterval(updateTimer, 1000);
    });
</script>
@endpush
@endsection
