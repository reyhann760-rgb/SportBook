@if ($paginator->hasPages())
    <nav class="flex items-center justify-center gap-1.5 mt-8" aria-label="Paginasi">
        @if ($paginator->onFirstPage())
            <span class="w-9 h-9 rounded-full flex items-center justify-center text-content-muted liquid-btn-glass opacity-40">‹</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" class="w-9 h-9 rounded-full flex items-center justify-center text-white liquid-btn-glass">‹</a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="px-2 text-content-muted">{{ $element }}</span>
            @endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold text-brand-onAccent liquid-btn-primary">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-semibold text-content-secondary hover:text-white liquid-btn-glass">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" class="w-9 h-9 rounded-full flex items-center justify-center text-white liquid-btn-glass">›</a>
        @else
            <span class="w-9 h-9 rounded-full flex items-center justify-center text-content-muted liquid-btn-glass opacity-40">›</span>
        @endif
    </nav>
@endif
