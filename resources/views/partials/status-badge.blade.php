@php
    $map = ['pending' => 'badge-yellow', 'confirmed' => 'badge-blue', 'completed' => 'badge-green', 'cancelled' => 'badge-red'];
@endphp
<span class="badge {{ $map[$booking->status] ?? 'badge-gray' }}">{{ $booking->statusLabel() }}</span>
