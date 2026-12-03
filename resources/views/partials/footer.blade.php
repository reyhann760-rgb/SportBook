<footer class="relative z-20 max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 pt-10 pb-8">
    <div class="glass-card rounded-[24px] p-8 md:p-10">
        <div class="grid gap-10 md:grid-cols-4">
            <div class="md:col-span-2">
                @include('partials.logo')
                <p class="text-xs sm:text-sm text-content-secondary mt-4 max-w-sm leading-relaxed">Platform marketplace booking lapangan olahraga. Temukan, pesan, dan nikmati fasilitas olahraga favoritmu dengan mudah.</p>
            </div>
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-3.5">Jelajahi</h4>
                <ul class="space-y-2.5 text-xs sm:text-sm text-content-secondary">
                    <li><a class="hover:text-brand-primary transition-colors" href="{{ route('venues.index') }}">Semua Lapangan</a></li>
                    <li><a class="hover:text-brand-primary transition-colors" href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a class="hover:text-brand-primary transition-colors" href="{{ route('help') }}">Pusat Bantuan</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-white mb-3.5">Untuk Mitra</h4>
                <ul class="space-y-2.5 text-xs sm:text-sm text-content-secondary">
                    <li><a class="hover:text-brand-primary transition-colors" href="{{ route('register', ['role' => 'owner']) }}">Daftarkan Lapangan</a></li>
                    <li><a class="hover:text-brand-primary transition-colors" href="{{ route('login') }}">Masuk Dashboard</a></li>
                    <li><a class="hover:text-brand-primary transition-colors" href="{{ route('about') }}">rehan1283@student.unri.ac.id</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/[0.08] mt-8 pt-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-content-muted">
            <div class="flex flex-col items-center sm:items-start gap-1">
                <span>© {{ date('Y') }} SPORTBOOK-Rehan-2403111283.</span>
                
            </div>
            <span class="inline-flex items-center gap-1.5"><span class="w-1.5 h-1.5 rounded-full bg-brand-primary shadow-[0_0_8px_#2EE57D]"></span> All systems operational</span>
        </div>
    </div>
</footer>
