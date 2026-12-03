@php
    $p = $booking->payment;
    [$cls, $txt] = match ($p?->status) {
        'paid' => ['badge-green', 'Lunas'],
        'refunded' => ['badge-gray', 'Refund'],
        'unpaid' => ['badge-yellow', 'Bayar di Tempat'],
        default => ['badge-gray', 'Belum Bayar'],
    };
@endphp
<span class="badge {{ $cls }}">{{ $txt }}</span>
