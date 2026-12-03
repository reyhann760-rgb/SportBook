@extends('layouts.base')

@section('body')
<div class="relative min-h-screen overflow-hidden flex items-center justify-center px-4 py-10">
    <div class="absolute inset-0 z-0">
        <img src="https://cdn.phototourl.com/anon/2026-12-02-59678e35-9c3f-4a3c-8b73-bae38486e1d5.png" alt="" onerror="this.remove()" class="w-full h-full object-cover object-right">
        <div class="absolute inset-0 bg-gradient-to-b from-canvas/90 via-canvas/85 to-canvas"></div>
    </div>
    <div class="hidden md:block absolute top-0 right-0 w-36 h-72 corner-ribbon-right z-10 pointer-events-none opacity-70"></div>
    <div class="relative z-20 w-full max-w-[460px]">
        <div class="flex justify-center mb-6">
            <div class="liquid-floating-pill rounded-full px-5 py-2.5 inline-flex items-center">@include('partials.logo')</div>
        </div>
        <div class="liquid-floating-pill rounded-[24px] p-7 sm:p-8">
            @yield('content')
        </div>
        <p class="text-center mt-6"><a href="{{ route('home') }}" class="px-4 h-9 rounded-full liquid-btn-glass text-xs font-semibold text-content-secondary hover:text-white inline-flex items-center gap-1.5"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke beranda</a></p>
    </div>
</div>
@endsection
