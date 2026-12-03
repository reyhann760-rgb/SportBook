@php
    $nav = fn ($pattern) => request()->routeIs($pattern);
    $tabActive = 'px-4 py-1.5 rounded-full bg-white/[0.12] border border-white/20 text-xs font-bold text-white shadow-sm transition-all inline-flex items-center gap-1.5';
    $tabIdle = 'px-4 py-1.5 rounded-full border border-transparent text-xs font-semibold text-content-secondary hover:text-white transition-all inline-flex items-center gap-1.5';
@endphp
<div class="fixed top-0 left-0 right-0 z-50 px-4 sm:px-6 lg:px-8 pt-4 pointer-events-none">
    <header class="max-w-[1400px] mx-auto liquid-floating-pill rounded-full px-4 sm:px-6 h-16 flex items-center justify-between gap-4 pointer-events-auto">
        @include('partials.logo')

        {{-- Center Segmented Navigation Pill Tabs --}}
        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center p-1 rounded-full bg-white/[0.04] border border-white/[0.08]">
            <a href="{{ route('home') }}" class="{{ $nav('home') ? $tabActive : $tabIdle }}">
                @if ($nav('home')) <span class="w-1.5 h-1.5 rounded-full bg-brand-primary shadow-[0_0_8px_#2EE57D]"></span> @endif
                <span>Beranda</span>
            </a>
            <a href="{{ route('venues.index') }}" class="{{ $nav('venues.*') ? $tabActive : $tabIdle }}">
                @if ($nav('venues.*')) <span class="w-1.5 h-1.5 rounded-full bg-brand-primary shadow-[0_0_8px_#2EE57D]"></span> @endif
                <span>Lapangan</span>
            </a>
            <div class="relative group">
                <button type="button" class="{{ $tabIdle }} cursor-pointer" aria-haspopup="true">
                    <span>Kategori</span><i data-lucide="chevron-down" class="w-3.5 h-3.5"></i>
                </button>
                <div class="absolute top-full pt-3 left-0 hidden group-hover:block group-focus-within:block min-w-[210px]">
                    <div class="liquid-floating-pill rounded-[20px] p-2">
                        @foreach ($navCategories as $c)
                            <a href="{{ route('venues.index', ['kategori' => $c->slug]) }}" class="flex items-center gap-3 px-3 py-2 rounded-xl text-xs font-semibold text-content-secondary hover:text-white hover:bg-white/[0.08] transition-colors">
                                <span class="w-6 h-6 flex items-center justify-center">@include('partials.sport-icon', ['icon' => $c->icon, 'size' => 'w-4 h-4'])</span>{{ $c->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
            <a href="{{ route('about') }}" class="{{ $nav('about') ? $tabActive : $tabIdle }}">Tentang Kami</a>
            <a href="{{ route('help') }}" class="{{ $nav('help') ? $tabActive : $tabIdle }}">Bantuan</a>
        </nav>

        {{-- Right Action Icons & Profile Pill --}}
        <div class="hidden sm:flex items-center gap-2.5 shrink-0">
            <a href="{{ route('venues.index') }}" aria-label="Cari lapangan" class="w-9 h-9 rounded-full liquid-btn-glass flex items-center justify-center text-content-secondary hover:text-white">
                <i data-lucide="search" class="w-4 h-4"></i>
            </a>
            @auth
                <div class="relative">
                    <button type="button" onclick="toggleEl('user-menu')" class="flex items-center gap-2 pl-1 pr-3 py-1 rounded-full liquid-btn-glass cursor-pointer">
                        <span class="w-7 h-7 rounded-full bg-brand-primary text-brand-onAccent text-xs font-extrabold flex items-center justify-center">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                        <span class="text-xs font-bold text-white max-w-[100px] truncate">{{ explode(' ', auth()->user()->name)[0] }}</span>
                        <i data-lucide="chevron-down" class="w-3.5 h-3.5 text-content-secondary"></i>
                    </button>
                    <div id="user-menu" class="hidden absolute right-0 top-12 w-56 liquid-floating-pill rounded-[20px] p-2 z-50">
                        <div class="px-3 py-2 border-b border-white/10 mb-1">
                            <p class="text-xs font-bold text-white truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] text-brand-primary font-semibold">{{ auth()->user()->roleLabel() }}</p>
                        </div>
                        <a href="{{ auth()->user()->dashboardRoute() }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-content-secondary hover:text-white hover:bg-white/[0.08]"><i data-lucide="layout-grid" class="w-4 h-4 text-brand-primary"></i> Dashboard</a>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-content-secondary hover:text-white hover:bg-white/[0.08]"><i data-lucide="user" class="w-4 h-4"></i> Profil Saya</a>
                        <form method="POST" action="{{ route('logout') }}">@csrf
                            <button class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-xs font-semibold text-red-300 hover:bg-red-400/10 cursor-pointer"><i data-lucide="log-out" class="w-4 h-4"></i> Keluar</button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="px-4 h-9 rounded-full text-xs font-semibold text-white liquid-btn-glass inline-flex items-center">Login</a>
                <a href="{{ route('register') }}" class="px-5 h-9 rounded-full text-xs font-bold text-brand-onAccent liquid-btn-primary active:scale-[0.98] inline-flex items-center">Daftar</a>
            @endauth
        </div>

        <button type="button" onclick="toggleEl('mobile-menu')" aria-label="Menu" class="lg:hidden w-9 h-9 rounded-full liquid-btn-glass text-white flex items-center justify-center"><i data-lucide="menu" class="w-4 h-4"></i></button>
    </header>

    <div id="mobile-menu" class="hidden lg:hidden max-w-[1400px] mx-auto mt-2 liquid-floating-pill rounded-[24px] p-5 pointer-events-auto">
        <div class="flex flex-col gap-1">
            <a href="{{ route('home') }}" class="px-3 py-2 rounded-xl text-sm font-semibold {{ $nav('home') ? 'bg-white/[0.08] text-brand-primary' : 'text-content-secondary hover:text-white' }}">Beranda</a>
            <a href="{{ route('venues.index') }}" class="px-3 py-2 rounded-xl text-sm font-semibold {{ $nav('venues.*') ? 'bg-white/[0.08] text-brand-primary' : 'text-content-secondary hover:text-white' }}">Lapangan</a>
            @foreach ($navCategories as $c)
                <a href="{{ route('venues.index', ['kategori' => $c->slug]) }}" class="py-1.5 pl-6 text-xs font-medium text-content-secondary hover:text-white">{{ $c->name }}</a>
            @endforeach
            <a href="{{ route('about') }}" class="px-3 py-2 rounded-xl text-sm font-semibold {{ $nav('about') ? 'bg-white/[0.08] text-brand-primary' : 'text-content-secondary hover:text-white' }}">Tentang Kami</a>
            <a href="{{ route('help') }}" class="px-3 py-2 rounded-xl text-sm font-semibold {{ $nav('help') ? 'bg-white/[0.08] text-brand-primary' : 'text-content-secondary hover:text-white' }}">Bantuan</a>
            <div class="grid grid-cols-2 gap-3 pt-3 border-t border-white/10 mt-2">
                @auth
                    <a href="{{ auth()->user()->dashboardRoute() }}" class="h-10 rounded-full text-xs font-semibold text-white liquid-btn-glass inline-flex items-center justify-center">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="w-full h-10 rounded-full text-xs font-bold text-brand-onAccent liquid-btn-primary">Keluar</button></form>
                @else
                    <a href="{{ route('login') }}" class="h-10 rounded-full text-xs font-semibold text-white liquid-btn-glass inline-flex items-center justify-center">Login</a>
                    <a href="{{ route('register') }}" class="h-10 rounded-full text-xs font-bold text-brand-onAccent liquid-btn-primary inline-flex items-center justify-center">Daftar</a>
                @endauth
            </div>
        </div>
    </div>
</div>
