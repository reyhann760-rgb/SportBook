<div class="mb-7 overflow-x-auto no-scrollbar">
    <div class="inline-flex items-center p-1 rounded-full liquid-floating-pill">
        @foreach ([['customer.dashboard', 'Ringkasan', 'layout-grid'], ['bookings.index', 'Riwayat Booking', 'calendar-check'], ['profile.edit', 'Profil Saya', 'user']] as [$r, $l, $i])
            @php $on = request()->routeIs($r); @endphp
            <a href="{{ route($r) }}" class="shrink-0 px-4 py-1.5 rounded-full text-xs inline-flex items-center gap-2 transition-all {{ $on ? 'bg-white/[0.12] border border-white/20 font-bold text-white shadow-sm' : 'border border-transparent font-semibold text-content-secondary hover:text-white' }}">
                <i data-lucide="{{ $i }}" class="w-3.5 h-3.5 {{ $on ? 'text-brand-primary' : '' }}"></i>
                <span>{{ $l }}</span>
            </a>
        @endforeach
    </div>
</div>
