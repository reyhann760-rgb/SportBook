@extends('layouts.base')

@php
    $u = auth()->user();
    $menu = $u->isAdmin() ? [
        ['admin.dashboard', 'layout-grid', 'Dashboard', 'admin.dashboard'],
        ['admin.users.index', 'users', 'Pengguna', 'admin.users.*'],
        ['admin.venues.index', 'building-2', 'Tempat Olahraga', 'admin.venues.*'],
        ['admin.categories.index', 'tags', 'Kategori', 'admin.categories.*'],
        ['admin.bookings.index', 'calendar-check', 'Reservasi', 'admin.bookings.*'],
    ] : [
        ['owner.dashboard', 'layout-grid', 'Dashboard', 'owner.dashboard'],
        ['owner.venues.index', 'building-2', 'Tempat Saya', 'owner.venues.*'],
        ['owner.bookings.index', 'calendar-check', 'Reservasi', 'owner.bookings.*'],
    ];
    $tabActive = 'px-4 py-1.5 rounded-full bg-white/[0.12] border border-white/20 text-xs font-bold text-white shadow-sm transition-all whitespace-nowrap';
    $tabIdle = 'px-4 py-1.5 rounded-full border border-transparent text-xs font-semibold text-content-secondary hover:text-white transition-all whitespace-nowrap';
@endphp

@section('body')
<div class="min-h-screen p-4 sm:p-6 lg:px-8 lg:py-7 max-w-[1560px] mx-auto flex gap-5 lg:gap-7">

    {{-- Mobile Drawer Overlay --}}
    <div id="side-overlay" onclick="toggleSide()" class="hidden fixed inset-0 bg-black/70 backdrop-blur-sm z-40 md:hidden"></div>

    {{-- Mobile Slide-Over Drawer --}}
    <aside id="sidebar" class="fixed top-4 left-4 bottom-4 z-50 w-[264px] -translate-x-[120%] transition-transform liquid-floating-pill rounded-[24px] flex flex-col p-5 md:hidden">
        <div class="flex items-center justify-between mb-6 px-1">
            @include('partials.logo')
            <button type="button" onclick="toggleSide()" aria-label="Tutup Menu" class="w-8 h-8 rounded-full liquid-btn-glass text-content-secondary hover:text-white flex items-center justify-center"><i data-lucide="x" class="w-4 h-4"></i></button>
        </div>
        <p class="text-[11px] font-semibold uppercase tracking-wider text-content-muted px-3 mb-2">{{ $u->isAdmin() ? 'Administrator' : 'Pemilik Lapangan' }}</p>
        <nav class="space-y-1.5 flex-1 overflow-y-auto no-scrollbar">
            @foreach ($menu as [$route, $icon, $label, $pattern])
                <a href="{{ route($route) }}" class="side-link {{ request()->routeIs($pattern) ? 'active' : '' }}"><i data-lucide="{{ $icon }}" class="w-[18px] h-[18px]"></i>{{ $label }}</a>
            @endforeach
            <a href="{{ route('home') }}" class="side-link"><i data-lucide="globe" class="w-[18px] h-[18px]"></i>Lihat Website</a>
            <a href="{{ route('profile.edit') }}" class="side-link {{ request()->routeIs('profile.*') ? 'active' : '' }}"><i data-lucide="user" class="w-[18px] h-[18px]"></i>Profil</a>
        </nav>
        <div class="pt-4 border-t border-white/10">
            <div class="flex items-center gap-3 px-2 mb-3">
                <span class="w-9 h-9 rounded-full bg-brand-primary text-brand-onAccent flex items-center justify-center text-sm font-extrabold">{{ strtoupper(substr($u->name, 0, 1)) }}</span>
                <div class="min-w-0"><p class="text-sm font-bold text-white truncate">{{ $u->name }}</p><p class="text-[11px] text-content-secondary truncate">{{ $u->email }}</p></div>
            </div>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button class="w-full h-10 rounded-full liquid-btn-glass text-xs font-semibold text-red-300 inline-flex items-center justify-center gap-2"><i data-lucide="log-out" class="w-4 h-4"></i> Keluar</button>
            </form>
        </div>
    </aside>

    {{-- LEFT FLOATING ICON RAIL SIDEBAR (Desktop & Tablet) --}}
    <aside aria-label="Navigasi Ikon Mengambang" class="hidden md:flex flex-col items-center shrink-0 w-14 pt-1">
        {{-- Top Floating Circular Brand Logo Button --}}
        <a href="{{ route('home') }}" title="SportBook Beranda" class="w-12 h-12 rounded-full liquid-floating-pill flex items-center justify-center group hover:border-brand-primary/60 transition-all mb-10">
            <svg class="w-6 h-6 transition-transform group-hover:scale-110" viewBox="0 0 32 32" fill="none">
                <path d="M23.5 7H12.2C9.8 7 8 8.6 8 10.8C8 12.9 9.6 14.3 12.1 14.7L18.4 15.7C19.6 15.9 20.3 16.5 20.3 17.4C20.3 18.4 19.4 19 18 19H7.5L6 24H18.2C22.4 24 25.2 21.8 25.2 18.3C25.2 15.2 23.1 13.4 19.6 12.8L13.5 11.8C12.5 11.6 12 11.1 12 10.4C12 9.6 12.7 9.1 13.9 9.1H22.2L23.5 7Z" fill="url(#sb_rail_grad)"/>
                <defs>
                    <linearGradient id="sb_rail_grad" x1="6" y1="7" x2="25.2" y2="24" gradientUnits="userSpaceOnUse">
                        <stop stop-color="#45F28F"/>
                        <stop offset="1" stop-color="#2EE57D"/>
                    </linearGradient>
                </defs>
            </svg>
        </a>

        {{-- Detached Vertical Floating Icon Rail --}}
        <div class="sticky top-8 liquid-floating-pill rounded-full py-2.5 px-2 flex flex-col items-center gap-2.5">
            @foreach ($menu as [$route, $icon, $label, $pattern])
                @php $active = request()->routeIs($pattern); @endphp
                <a href="{{ route($route) }}" title="{{ $label }}" class="w-10 h-10 rounded-[14px] flex items-center justify-center transition-all {{ $active ? 'rail-icon-active' : 'text-content-secondary hover:text-white hover:bg-white/[0.08]' }}">
                    <i data-lucide="{{ $icon }}" class="w-4 h-4 {{ $active ? 'stroke-[2.25]' : '' }}"></i>
                </a>
            @endforeach

            <div class="w-6 h-px bg-white/10 my-0.5"></div>

            <a href="{{ route('home') }}" title="Lihat Website" class="w-10 h-10 rounded-[14px] text-content-secondary hover:text-white hover:bg-white/[0.08] flex items-center justify-center transition-all">
                <i data-lucide="globe" class="w-4 h-4"></i>
            </a>
            <a href="{{ route('profile.edit') }}" title="Profil Saya" class="w-10 h-10 rounded-[14px] flex items-center justify-center transition-all {{ request()->routeIs('profile.*') ? 'rail-icon-active' : 'text-content-secondary hover:text-white hover:bg-white/[0.08]' }}">
                <i data-lucide="settings" class="w-4 h-4"></i>
            </a>
        </div>
    </aside>

    {{-- RIGHT MAIN WORKSPACE COLUMN --}}
    <div class="flex-1 min-w-0 flex flex-col gap-6">

        {{-- FLOATING TOP PILL HEADER --}}
        <header class="liquid-floating-pill rounded-full px-4 sm:px-6 h-16 flex items-center justify-between gap-4 relative z-30">
            <div class="flex items-center gap-3 shrink-0">
                <button type="button" onclick="toggleSide()" aria-label="Menu" class="md:hidden w-9 h-9 rounded-full liquid-btn-glass text-white flex items-center justify-center">
                    <i data-lucide="menu" class="w-4 h-4"></i>
                </button>
                <a href="{{ route($menu[0][0]) }}" class="flex items-center gap-2">
                    <span class="text-base sm:text-lg font-extrabold tracking-tight text-brand-primary">SportBook</span>
                    <span class="hidden sm:inline-flex px-2.5 py-0.5 rounded-full bg-brand-primary/15 border border-brand-primary/30 text-[10px] font-bold uppercase tracking-wider text-brand-primary">{{ $u->isAdmin() ? 'Admin' : 'Mitra' }}</span>
                </a>
            </div>

            {{-- Right Action Icons & Profile Pill --}}
            <div class="flex items-center gap-2.5 shrink-0">
                <a href="{{ route('home') }}" title="Lihat Website" aria-label="Lihat Website" class="w-9 h-9 rounded-full liquid-btn-glass flex items-center justify-center text-content-secondary hover:text-white">
                    <i data-lucide="globe" class="w-4 h-4"></i>
                </a>
                <div class="relative">
                    <button type="button" onclick="toggleEl('dash-user-menu')" class="flex items-center gap-2 pl-1 pr-2.5 py-1 rounded-full liquid-btn-glass cursor-pointer">
                        <span class="w-7 h-7 rounded-full bg-brand-primary text-brand-onAccent text-xs font-extrabold flex items-center justify-center">{{ strtoupper(substr($u->name, 0, 1)) }}</span>
                        <span class="hidden sm:inline text-xs font-bold text-white max-w-[100px] truncate">{{ explode(' ', $u->name)[0] }}</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-content-secondary"></i>
                    </button>
                    <div id="dash-user-menu" class="hidden absolute right-0 top-12 w-56 liquid-floating-pill rounded-[20px] p-2 z-50">
                        <div class="px-3 py-2 border-b border-white/10 mb-1">
                            <p class="text-xs font-bold text-white truncate">{{ $u->name }}</p>
                            <p class="text-[11px] text-brand-primary font-semibold">{{ $u->roleLabel() }}</p>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-content-secondary hover:text-white hover:bg-white/[0.08]"><i data-lucide="user" class="w-4 h-4"></i> Profil Saya</a>
                        <a href="{{ route('home') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-content-secondary hover:text-white hover:bg-white/[0.08]"><i data-lucide="globe" class="w-4 h-4"></i> Lihat Website</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-red-300 hover:bg-red-400/10 cursor-pointer"><i data-lucide="log-out" class="w-4 h-4"></i> Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- SUBHEADER: GREETING / HEADING & FLOATING ACTION PILLS --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-1">
            <div>
                <h1 class="text-2xl sm:text-[32px] font-extrabold tracking-tight text-white">
                    @yield('heading')
                </h1>
                @hasSection('subheading')
                    <p class="text-xs sm:text-sm text-content-secondary mt-1">@yield('subheading')</p>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <div class="h-10 px-4 rounded-full liquid-btn-glass text-xs font-semibold text-gray-200 flex items-center gap-2">
                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-brand-primary"></i>
                    <span>{{ now()->translatedFormat('d M Y') }}</span>
                </div>
                @yield('header_actions')
            </div>
        </div>

        {{-- MAIN WORKSPACE CONTENT --}}
        <main class="fade-in pb-8">
            @yield('content')
        </main>
    </div>
</div>

<script>
    function toggleSide() {
        document.getElementById('sidebar').classList.toggle('-translate-x-[120%]');
        document.getElementById('side-overlay').classList.toggle('hidden');
    }
</script>
@endsection
