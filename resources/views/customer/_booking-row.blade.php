<a href="{{ route('bookings.show', $b) }}" class="flex flex-col sm:flex-row sm:items-center gap-4 p-4 rounded-[18px] bg-white/[0.04] border border-white/10 hover:border-brand-primary/40 hover:bg-white/[0.06] transition-all group">
    <div class="w-12 h-12 rounded-xl court-cover flex items-center justify-center shrink-0 border border-white/10">@include('partials.sport-icon', ['icon' => $b->court->category->icon ?? 'other', 'size' => 'w-7 h-7'])</div>
    <div class="flex-1 min-w-0">
        <p class="text-sm font-bold text-white truncate group-hover:text-brand-primary transition-colors">{{ $b->court->venue->name }} <span class="text-content-secondary font-medium">· {{ $b->court->name }}</span></p>
        <p class="text-xs text-content-secondary mt-0.5">{{ $b->play_date->translatedFormat('D, d M Y') }} · <span class="tabular-nums">{{ $b->timeLabel() }}</span></p>
        <p class="text-[11px] text-content-muted mt-0.5 tabular-nums">{{ $b->code }}</p>
    </div>
    <div class="flex sm:flex-col items-center sm:items-end justify-between gap-2">
        <span class="text-sm font-bold text-brand-primary tabular-nums">{{ \App\Support\Rupiah::format($b->total_price) }}</span>
        @include('partials.status-badge', ['booking' => $b])
    </div>
</a>
