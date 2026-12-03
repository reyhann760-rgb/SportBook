@extends('layouts.app')
@section('title', 'Booking '.$booking->code)

@section('content')
@php $v = $booking->court->venue; $canCancel = in_array($booking->status, ['pending', 'confirmed']) && $booking->startsAt()->gte(now()->addHours(2)); @endphp
<section class="max-w-[900px] mx-auto px-4 sm:px-6 py-8">
    <a href="{{ route('bookings.index') }}" class="inline-flex items-center gap-2 px-4 h-9 rounded-full liquid-btn-glass text-xs font-semibold text-content-secondary hover:text-white mb-6"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Riwayat booking</a>

    <div class="glass-card rounded-[20px] p-7">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="text-xs font-semibold text-brand-primary uppercase tracking-wider">{{ $booking->court->category->name }}</p>
                <h1 class="text-2xl font-extrabold text-white tracking-tight mt-1">{{ $v->name }}</h1>
                <p class="text-sm text-content-secondary mt-1 flex items-center gap-1.5"><i data-lucide="map-pin" class="w-4 h-4 text-brand-primary"></i>{{ $v->address }}, {{ $v->city }}</p>
            </div>
            <div class="flex flex-col items-end gap-2">@include('partials.status-badge', ['booking' => $booking]) @include('partials.payment-badge', ['booking' => $booking])</div>
        </div>

        <dl class="grid sm:grid-cols-2 gap-x-8 gap-y-4 mt-6 pt-6 border-t border-white/10 text-sm">
            @foreach ([
                'Kode Booking' => $booking->code,
                'Lapangan' => $booking->court->name,
                'Tanggal' => $booking->play_date->translatedFormat('l, d F Y'),
                'Jam' => $booking->timeLabel().' ('.($booking->end_hour - $booking->start_hour).' jam)',
                'Metode Pembayaran' => $booking->payment?->methodLabel() ?? '-',
                'Referensi' => $booking->payment?->reference ?? '-',
            ] as $k => $val)
                <div><dt class="text-xs text-content-secondary">{{ $k }}</dt><dd class="font-semibold text-white mt-0.5">{{ $val }}</dd></div>
            @endforeach
            @if ($booking->notes)<div class="sm:col-span-2"><dt class="text-xs text-content-secondary">Catatan</dt><dd class="font-semibold text-white mt-0.5">{{ $booking->notes }}</dd></div>@endif
        </dl>

        <div class="flex items-center justify-between mt-6 pt-6 border-t border-white/10">
            <div><span class="block text-xs text-content-secondary">Total Biaya</span><span class="text-2xl font-extrabold text-brand-primary tabular-nums">{{ \App\Support\Rupiah::format($booking->total_price) }}</span></div>
            <div class="flex gap-2">
                @if ($booking->status === 'pending')
                    <a href="{{ route('bookings.pay', $booking) }}" class="h-11 px-6 rounded-full liquid-btn-primary text-brand-onAccent text-sm font-bold inline-flex items-center">Bayar Sekarang</a>
                @endif
                @if ($canCancel)
                    <form method="POST" action="{{ route('bookings.cancel', $booking) }}" onsubmit="return confirm('Batalkan booking ini?')">@csrf
                        <button class="h-11 px-6 rounded-full btn-danger text-sm font-bold">Batalkan</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    @if ($booking->status === 'completed')
        <div class="glass-card rounded-[20px] p-7 mt-6">
            <h2 class="text-base font-bold text-white mb-3">Ulasan Anda</h2>
            @if ($booking->review)
                <div class="flex gap-0.5 mb-2">@for ($i = 1; $i <= 5; $i++) <i data-lucide="star" class="w-4 h-4 {{ $i <= $booking->review->rating ? 'text-yellow-400 fill-yellow-400' : 'text-white/20' }}"></i> @endfor</div>
                <p class="text-sm text-content-secondary">{{ $booking->review->comment ?: 'Tanpa komentar.' }}</p>
            @else
                <form method="POST" action="{{ route('bookings.review', $booking) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="sb-label">Penilaian</label>
                        <div class="flex gap-2" id="stars">
                            @for ($i = 1; $i <= 5; $i++)
                                <label class="cursor-pointer"><input type="radio" name="rating" value="{{ $i }}" class="sr-only peer" @checked(old('rating', 5) == $i)>
                                <span class="w-11 h-11 rounded-xl liquid-btn-glass flex items-center justify-center gap-1 text-sm font-bold text-content-secondary peer-checked:!border-brand-primary peer-checked:text-brand-primary peer-checked:bg-brand-primary/15">{{ $i }}<i data-lucide="star" class="w-3.5 h-3.5 fill-current" aria-hidden="true"></i></span></label>
                            @endfor
                        </div>
                        @error('rating')<p class="sb-error">{{ $message }}</p>@enderror
                    </div>
                    <div><label class="sb-label">Komentar</label><textarea name="comment" rows="3" class="sb-textarea" placeholder="Bagaimana pengalaman bermain kamu?">{{ old('comment') }}</textarea></div>
                    <button class="h-11 px-6 rounded-full liquid-btn-primary text-brand-onAccent text-sm font-bold">Kirim Ulasan</button>
                </form>
            @endif
        </div>
    @endif
</section>
@endsection
