@php
    $img = $venue->imageUrl();
    $rating = $venue->reviews_avg_rating ? number_format($venue->reviews_avg_rating, 1) : null;
    $cat = $venue->courts->first()?->category;
@endphp
<a href="{{ route('venues.show', $venue) }}" class="group glass-card rounded-[20px] overflow-hidden hover:-translate-y-1 transition-all duration-300 flex flex-col fade-in">
    <div class="relative h-[190px] w-full overflow-hidden court-cover border-b border-white/[0.12]">
        <div class="absolute inset-0 flex items-center justify-center opacity-50">@include('partials.sport-icon', ['icon' => $cat?->icon ?? 'other', 'size' => 'w-16 h-16'])</div>
        @if ($img)
            <img src="{{ $img }}" alt="{{ $venue->name }}" loading="lazy" onerror="this.remove()" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
        @endif
        <div class="absolute inset-x-0 bottom-0 h-14 bg-gradient-to-t from-[#080B0A]/75 via-[#080B0A]/25 to-transparent pointer-events-none"></div>
        @if ($cat)
            <div class="absolute top-3 left-3 glass-badge px-2.5 py-1 rounded-[10px] text-[11px] font-bold text-white z-10">{{ $cat->name }}</div>
        @endif
        <div class="absolute top-3 right-3 glass-badge px-2.5 py-1 rounded-[10px] flex items-center gap-1 z-10">
            <i data-lucide="star" class="w-3.5 h-3.5 text-yellow-400 fill-yellow-400"></i>
            <span class="text-xs font-bold text-white tabular-nums">{{ $rating ?? 'Baru' }}</span>
        </div>
    </div>
    <div class="relative z-10 p-4 sm:p-[18px] flex-1 flex flex-col justify-between">
        <div>
            <h3 class="text-[17px] sm:text-[18px] font-bold text-white truncate group-hover:text-brand-primary transition-colors">{{ $venue->name }}</h3>
            <div class="flex items-center gap-1.5 mt-1.5">
                <i data-lucide="map-pin" class="w-3.5 h-3.5 text-brand-primary shrink-0"></i>
                <span class="text-[13px] text-content-secondary truncate">{{ $venue->city }}</span>
            </div>
        </div>
        <div class="flex items-center justify-between mt-4 pt-3 border-t border-white/[0.09]">
            <span class="text-[15px] font-bold text-brand-primary tabular-nums">{{ $venue->min_price ? \App\Support\Rupiah::format($venue->min_price).' / jam' : 'Hubungi kami' }}</span>
            <span aria-hidden="true" class="w-9 h-9 rounded-full liquid-btn-glass text-white flex items-center justify-center group-hover:!bg-brand-primary group-hover:!text-brand-onAccent group-hover:shadow-cta transition-all">
                <i data-lucide="arrow-right" class="w-4 h-4 stroke-[2.25]"></i>
            </span>
        </div>
    </div>
</a>
