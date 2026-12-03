<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SportBook') — SportBook</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}?v=1" sizes="any">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/favicon.svg') }}?v=1">
    <link rel="apple-touch-icon" href="{{ asset('favicon.png') }}?v=1">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: {
                fontFamily: { sans: ['"Plus Jakarta Sans"', '"Inter"', 'sans-serif'] },
                colors: {
                    canvas: '#080B0A',
                    surface: { 1: '#111614', 2: '#171E1B' },
                    brand: { primary: '#2EE57D', hover: '#45F28F', pressed: '#1FC768', secondary: '#135E38', onAccent: '#061A0E' },
                    content: { primary: '#FFFFFF', secondary: '#9CA8A3', muted: '#6E7A75' },
                },
                boxShadow: {
                    cta: '0 4px 20px rgba(46, 229, 125, 0.32)',
                    floating: '0 20px 40px rgba(0, 0, 0, 0.65)',
                },
            } },
        };
    </script>
    <link rel="stylesheet" href="{{ asset('css/sportbook.css') }}">
    @stack('head')
</head>
<body class="antialiased selection:bg-brand-primary selection:text-brand-onAccent min-h-screen relative">

    {{-- Ambient Arena Background & Liquid Refraction Orbs --}}
    <div class="fixed inset-0 z-0 pointer-events-none overflow-hidden">
        <img src="https://cdn.phototourl.com/anon/2026-12-02-59678e35-9c3f-4a3c-8b73-bae38486e1d5.png" alt="" onerror="this.remove()" class="w-full h-full object-cover opacity-[0.05] scale-105">
        <div class="absolute inset-0 bg-gradient-to-br from-canvas via-canvas/95 to-[#06120B]"></div>
        <div class="absolute -top-24 left-10 w-[400px] h-[400px] bg-brand-primary/[0.09] rounded-full blur-[130px]"></div>
        <div class="absolute top-1/2 right-12 w-[380px] h-[380px] bg-brand-secondary/[0.20] rounded-full blur-[130px]"></div>
        <div class="absolute bottom-0 left-1/3 w-[340px] h-[340px] bg-brand-primary/[0.07] rounded-full blur-[120px]"></div>
    </div>

    {{-- Toast (flash message) --}}
    <div id="toast-container" class="fixed bottom-6 right-6 z-[60] flex flex-col gap-3 pointer-events-none max-w-[calc(100vw-3rem)]"></div>

    <div class="relative z-10 min-h-screen">
        @yield('body')
    </div>

    <script>
        function showToast(message, type = 'success') {
            const c = document.getElementById('toast-container');
            const t = document.createElement('div');
            const dot = type === 'error' ? '#f87171' : '#2EE57D';
            const border = type === 'error' ? 'border-red-400/45' : 'border-brand-primary/45';
            t.className = `liquid-floating-pill rounded-full px-4 py-3 flex items-center gap-3 text-xs font-medium text-white ${border} pointer-events-auto fade-in`;
            t.innerHTML = `<span style="background:${dot};box-shadow:0 0 8px ${dot}" class="w-2 h-2 rounded-full shrink-0"></span><span>${message}</span>`;
            c.appendChild(t);
            setTimeout(() => { t.style.transition = 'opacity .35s, transform .35s'; t.style.opacity = 0; t.style.transform = 'translateY(8px)'; setTimeout(() => t.remove(), 350); }, 4200);
        }
        function updateLiquidSheen(e, card) {
            const r = card.getBoundingClientRect();
            card.style.setProperty('--mouse-x', (e.clientX - r.left) + 'px');
            card.style.setProperty('--mouse-y', (e.clientY - r.top) + 'px');
        }
        document.addEventListener('DOMContentLoaded', () => {
            window.lucide && lucide.createIcons();
            document.querySelectorAll('.glass-card').forEach(c => c.addEventListener('mousemove', e => updateLiquidSheen(e, c)));
            @if (session('success')) showToast(@json(session('success'))); @endif
            @if (session('error')) showToast(@json(session('error')), 'error'); @endif
        });
        function toggleEl(id) { document.getElementById(id).classList.toggle('hidden'); }
    </script>
    @stack('scripts')
</body>
</html>
