@php $size = $size ?? 'w-7 h-7'; @endphp
@switch($icon)
    @case('badminton')
        <svg class="{{ $size }} text-brand-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 4 10 3-2.2 8.3-7.5-2.2L7 4Z"/><path d="m7.3 5.2 7.9 9.2M10.2 6.1l6.1 7.1M7.6 8.7l7.2 2.2M8.2 11.3l7.1 2.1M14.8 15.3l-1.4 4.1a2.1 2.1 0 0 1-4-1.2l1.1-3.8"/><path d="m10.5 14.6 4.1 1.2"/></svg>
        @break
    @case('futsal')
        <svg class="{{ $size }} text-brand-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m12 7 3.2 2.3-1.2 3.8h-4L8.8 9.3 12 7Z"/><path d="m12 3v4M20.5 9.5l-5.3-.2M17.3 19.3l-3.3-6.2M6.7 19.3l3.3-6.2M3.5 9.5l5.3-.2"/></svg>
        @break
    @case('basketball')
        <svg class="{{ $size }} text-brand-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3v18M5.6 5.6c4 2.2 6 6.5 6.4 15M18.4 5.6c-4 2.2-6 6.5-6.4 15"/></svg>
        @break
    @case('tenis')
        <svg class="{{ $size }} text-brand-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M5.6 5.6c4.2 2 6.8 6.7 6.8 12.8M18.4 5.6c-4.2 2-6.8 6.7-6.8 12.8"/></svg>
        @break
    @case('voli')
        <svg class="{{ $size }} text-brand-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 12 12 3M12 12l8.4 3M12 12 5 18M6.3 6.3c2.4 2.7 5.3 4.5 9.8 4.5M18.4 6.5c-1.3 3.4-3.2 6-7.5 8.1M6.2 16.9c3.5-.3 6.6-1.3 9.8-4.5"/></svg>
        @break
    @case('tenis-meja')
        <svg class="{{ $size }} text-brand-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.8 4.2a6.2 6.2 0 0 0-8.6 8.6l3 3 8.6-8.6-3-3Z"/><path d="m9.2 15.8 4.7 4.7 2.8-2.8-4.7-4.7M7.2 7.2l5.6 5.6"/><circle cx="19" cy="5" r="1.5"/></svg>
        @break
    @default
        <div class="{{ $size }} rounded-full bg-white/10 flex items-center justify-center text-white"><i data-lucide="more-horizontal" class="w-4 h-4"></i></div>
@endswitch
