@extends('layouts.app')
@section('title', 'Find Your Court, Book Your Game.')

@section('hero')
<div class="relative w-full overflow-hidden">
    <div class="absolute inset-0 z-0">
        <img src="https://cdn.phototourl.com/anon/2026-12-02-59678e35-9c3f-4a3c-8b73-bae38486e1d5.png" alt="SportBook Indoor Arena"
             onerror="this.remove()" class="w-full h-full object-cover object-right lg:object-center scale-105">
        <div class="absolute inset-0 hero-diagonal-mask"></div>
        <div class="absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-canvas to-transparent"></div>
    </div>
    <div class="hidden md:block absolute top-16 right-0 w-36 h-72 corner-ribbon-right z-10 pointer-events-none opacity-85"></div>

    <section class="relative z-20 max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 pt-28 pb-28 lg:pt-36 lg:pb-36">
        <div class="max-w-[600px]">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full liquid-btn-glass mb-6">
                <i data-lucide="zap" class="w-3.5 h-3.5 text-yellow-400 fill-yellow-400"></i>
                <span class="text-xs font-semibold text-gray-100 tracking-wide">Booking Lapangan Olahraga Jadi Lebih Mudah</span>
            </div>

            <h1 class="text-[38px] sm:text-[48px] lg:text-[56px] font-extrabold leading-[1.12] tracking-[-0.025em] text-white mb-5">
                Find Your Court,<br><span class="text-brand-primary">Book</span> Your Game.
            </h1>

            <p class="text-sm sm:text-base text-content-secondary leading-[1.6] max-w-[500px] mb-8">
                SportBook adalah platform booking lapangan olahraga terlengkap di Indonesia. Temukan, pesan, dan nikmati berbagai fasilitas olahraga favoritmu dengan mudah!
            </p>

            <form method="GET" action="{{ route('venues.index') }}" class="glass-search rounded-2xl md:rounded-full p-2 md:pl-5 flex flex-col md:flex-row items-stretch md:items-center gap-2 md:gap-0 shadow-2xl transition-all focus-within:border-brand-primary focus-within:ring-4 focus-within:ring-brand-primary/15 mb-8">
                <div class="flex items-center gap-3 flex-1 px-2 md:px-0 py-2 md:py-0">
                    <i data-lucide="search" class="w-4 h-4 text-content-secondary shrink-0"></i>
                    <input name="q" type="text" placeholder="Cari lapangan olahraga..." class="w-full bg-transparent text-sm text-white placeholder-content-muted focus:outline-none">
                </div>
                <div class="hidden md:block w-[1px] h-6 bg-white/[0.12] mx-3"></div>
                <div class="relative flex items-center gap-2 px-3 py-2.5 md:py-0 border-t md:border-t-0 border-white/10 min-w-[135px]">
                    <i data-lucide="map-pin" class="w-4 h-4 text-content-secondary shrink-0"></i>
                    <select name="city" aria-label="Pilih Lokasi" class="w-full bg-transparent text-sm font-medium text-white appearance-none cursor-pointer focus:outline-none pr-5">
                        <option value="all" class="bg-surface-1 text-white">Lokasi</option>
                        @foreach ($cities as $city)
                            <option value="{{ $city }}" class="bg-surface-1 text-white">{{ $city }}</option>
                        @endforeach
                    </select>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-content-secondary pointer-events-none absolute right-2"></i>
                </div>
                <button type="submit" class="h-[44px] px-6 rounded-full liquid-btn-primary active:scale-[0.98] text-brand-onAccent text-sm font-bold flex items-center justify-center gap-2 transition-all shrink-0">
                    <span>Cari Sekarang</span><i data-lucide="arrow-right" class="w-4 h-4 stroke-[2.5]"></i>
                </button>
            </form>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 sm:gap-5">
                @foreach ([['shield-check', 'Aman &<br>Terpercaya'], ['zap', 'Proses Cepat'], ['headphones', 'Customer Support<br>24/7'], ['star', 'Banyak Pilihan<br>Lapangan']] as [$ic, $tx])
                    <div class="flex items-center gap-2.5">
                        <div class="w-7 h-7 rounded-lg liquid-btn-glass border-brand-primary/30 flex items-center justify-center shrink-0">
                            <i data-lucide="{{ $ic }}" class="w-4 h-4 text-brand-primary {{ $ic === 'star' ? 'fill-brand-primary' : '' }}"></i>
                        </div>
                        <span class="text-xs font-medium text-gray-300 leading-tight">{!! $tx !!}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection

@section('content')
<div class="relative z-30 max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 -mt-14 lg:-mt-16">
    <div class="liquid-floating-pill rounded-[24px] p-3.5">
        <div class="flex lg:grid lg:grid-cols-7 gap-3 overflow-x-auto no-scrollbar snap-x">
            <a href="{{ route('home') }}#lapangan-populer"
               class="category-tab snap-start shrink-0 min-w-[115px] lg:min-w-0 flex flex-col items-center justify-center py-3.5 px-2 rounded-[14px] transition-all active:scale-[0.97] {{ !$active ? 'tab-active-fill text-brand-primary' : 'border border-transparent text-content-secondary hover:bg-white/[0.04] hover:text-white' }}">
                <div class="w-8 h-8 flex items-center justify-center mb-2">@include('partials.sport-icon', ['icon' => 'other'])</div>
                <span class="text-[13px] {{ !$active ? 'font-semibold' : 'font-medium' }}">Semua</span>
            </a>
            @foreach ($categories as $c)
                @php $on = $active && $active->id === $c->id; @endphp
                <a href="{{ route('home', ['kategori' => $c->slug]) }}#lapangan-populer"
                   class="category-tab snap-start shrink-0 min-w-[115px] lg:min-w-0 flex flex-col items-center justify-center py-3.5 px-2 rounded-[14px] transition-all active:scale-[0.97] {{ $on ? 'tab-active-fill text-brand-primary' : 'border border-transparent text-content-secondary hover:bg-white/[0.04] hover:text-white' }}">
                    <div class="w-8 h-8 flex items-center justify-center mb-2">@include('partials.sport-icon', ['icon' => $c->icon])</div>
                    <span class="text-[13px] {{ $on ? 'font-semibold' : 'font-medium' }}">{{ $c->name }}</span>
                </a>
            @endforeach
        </div>
    </div>
</div>

<section id="lapangan-populer" class="relative max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-20">
    <div class="hidden md:block absolute -left-10 top-6 w-28 h-56 corner-ribbon-left pointer-events-none opacity-80"></div>
    <div class="absolute top-36 left-1/4 w-72 h-72 bg-brand-primary/[0.08] rounded-full blur-[110px] pointer-events-none -z-10"></div>
    <div class="absolute bottom-16 right-1/4 w-80 h-80 bg-brand-secondary/[0.18] rounded-full blur-[120px] pointer-events-none -z-10"></div>

    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>@include('partials.section-title', ['title' => 'Lapangan Populer', 'subtitle' => 'Pilihan terbaik untuk pengalaman bermain yang lebih seru'])</div>
        <a href="{{ route('venues.index', $active ? ['kategori' => $active->slug] : []) }}" class="self-start sm:self-auto px-5 h-[40px] rounded-full text-xs sm:text-sm font-semibold text-white liquid-btn-glass inline-flex items-center gap-2">
            <span>Lihat Semua</span><i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($venues as $venue)
            @include('partials.venue-card', ['venue' => $venue])
        @empty
            <div class="col-span-full py-14 text-center glass-card rounded-2xl">
                <p class="text-white font-semibold mb-1">Belum ada lapangan {{ $active?->name }}</p>
                <p class="text-xs text-content-secondary mb-4">Coba pilih kategori olahraga lainnya.</p>
                <a href="{{ route('venues.index') }}" class="px-5 py-2.5 rounded-full liquid-btn-primary text-brand-onAccent text-xs font-bold inline-block">Tampilkan Semua</a>
            </div>
        @endforelse
    </div>
</section>

<section class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 pb-6">
    <div class="emerald-member-card rounded-[24px] p-8 md:p-12 flex flex-col md:flex-row md:items-center justify-between gap-6 overflow-hidden">
        <div class="absolute -right-10 -top-10 w-48 h-48 rounded-full bg-white/15 pointer-events-none"></div>
        <div class="absolute left-1/3 -bottom-16 w-44 h-44 rounded-full bg-black/10 pointer-events-none"></div>
        <div class="max-w-xl relative z-10">
            <h3 class="text-2xl md:text-3xl font-extrabold tracking-tight text-brand-onAccent">Punya tempat olahraga? <span class="underline decoration-brand-onAccent/40">Gabung jadi mitra.</span></h3>
            <p class="text-sm text-brand-onAccent/85 font-medium mt-2 leading-relaxed">Daftarkan lapangan Anda, atur harga dan jadwal, lalu terima reservasi online langsung dari dashboard pemilik.</p>
        </div>
        <a href="{{ route('register', ['role' => 'owner']) }}" class="relative z-10 h-[46px] px-7 rounded-full bg-brand-onAccent text-brand-primary hover:bg-black text-sm font-bold inline-flex items-center gap-2 self-start md:self-auto shadow-lg transition-all">Daftar sebagai Pemilik <i data-lucide="arrow-right" class="w-4 h-4"></i></a>
    </div>
</section>
@endsection
