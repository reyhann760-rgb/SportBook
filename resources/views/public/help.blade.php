@extends('layouts.app')
@section('title', 'Bantuan')

@section('content')
<section class="max-w-[680px] mx-auto px-4 sm:px-6 py-8 sm:py-9">
    <header>
        <span class="block w-5 h-0.5 rounded-full bg-brand-primary mb-2.5" aria-hidden="true"></span>
        <h1 class="text-2xl font-extrabold text-white">Pusat Bantuan</h1>
        <p class="text-xs sm:text-sm text-content-secondary mt-1">Jawaban untuk pertanyaan yang paling sering diajukan.</p>
    </header>

    <div class="space-y-2.5 mt-6">
        @foreach ([
            ['Bagaimana cara memesan lapangan?', 'Cari lapangan, buka halaman detail, pilih lapangan, tanggal, dan jam, lalu lanjutkan ke pembayaran. Anda harus login sebagai pelanggan.'],
            ['Berapa lama batas waktu pembayaran?', 'Booking yang belum dibayar akan dibatalkan otomatis setelah 60 menit sehingga slot kembali tersedia untuk pengguna lain.'],
            ['Metode pembayaran apa saja yang tersedia?', 'Anda dapat membayar melalui Virtual Account BCA atau Mandiri, GoPay, OVO, QRIS, atau memilih bayar di tempat.'],
            ['Bagaimana cara membatalkan reservasi?', 'Buka menu Riwayat Booking, pilih reservasi, lalu tekan Batalkan. Pembatalan tersedia paling lambat 2 jam sebelum jadwal bermain; pembayaran lunas akan ditandai untuk refund.'],
            ['Bagaimana cara memberi ulasan?', 'Setelah reservasi berstatus Selesai, buka detail booking dan berikan penilaian bintang beserta komentar.'],
            ['Bagaimana mendaftarkan venue saya?', 'Daftar sebagai pemilik, tambahkan venue beserta lapangan dan harganya. Venue akan tampil setelah disetujui administrator.'],
        ] as [$q, $a])
            <details class="glass-card rounded-xl px-4 py-3 group">
                <summary class="cursor-pointer text-xs sm:text-sm font-bold text-white flex items-center justify-between gap-4 list-none">
                    <span>{{ $q }}</span>
                    <i data-lucide="chevron-down" class="w-4 h-4 shrink-0 text-brand-primary transition-transform group-open:rotate-180" aria-hidden="true"></i>
                </summary>
                <p class="text-xs sm:text-sm text-content-secondary leading-relaxed mt-3 pr-7">{{ $a }}</p>
            </details>
        @endforeach
    </div>

    <div class="glass-card rounded-2xl p-4 sm:px-5 sm:py-4 mt-7 grid sm:grid-cols-3 gap-4 sm:gap-3">
        <div class="flex items-center gap-3 min-w-0">
            <i data-lucide="headphones" class="w-4 h-4 shrink-0 text-brand-primary" aria-hidden="true"></i>
            <div class="min-w-0">
                <p class="text-xs font-bold text-white">Customer Support</p>
                <p class="text-[10px] text-content-secondary">24/7</p>
            </div>
        </div>
        <a href="mailto:bantuan@sportbook.test" class="flex items-center gap-3 min-w-0 group">
            <i data-lucide="mail" class="w-4 h-4 shrink-0 text-brand-primary" aria-hidden="true"></i>
            <span class="min-w-0">
                <span class="block text-xs font-bold text-white">Email</span>
                <span class="block text-[10px] text-content-secondary group-hover:text-white transition-colors break-all">bantuan@sportbook.test</span>
            </span>
        </a>
        <a href="tel:080012345678" class="flex items-center gap-3 min-w-0 group">
            <i data-lucide="phone" class="w-4 h-4 shrink-0 text-brand-primary" aria-hidden="true"></i>
            <span class="min-w-0">
                <span class="block text-xs font-bold text-white">Telepon</span>
                <span class="block text-[10px] text-content-secondary group-hover:text-white transition-colors">0800-1234-5678</span>
            </span>
        </a>
    </div>
</section>
@endsection
