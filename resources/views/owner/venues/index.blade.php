@extends('layouts.dashboard')
@section('title', 'Tempat Saya')
@section('heading')
    Tempat Olahraga <span class="text-content-secondary font-bold">Saya</span>
@endsection
@section('subheading', 'Kelola tempat olahraga, lapangan, dan harga sewa.')
@section('header_actions')
    <a href="{{ route('owner.venues.create') }}" class="h-10 px-5 rounded-full liquid-btn-primary text-brand-onAccent text-xs font-bold inline-flex items-center gap-1.5"><i data-lucide="plus" class="w-4 h-4 stroke-[2.5]"></i> Tambah Tempat</a>
@endsection

@section('content')
<div class="grid md:grid-cols-2 xl:grid-cols-3 gap-6">
    @forelse ($venues as $v)
        @php $img = $v->imageUrl(); @endphp
        <div class="glass-card rounded-[20px] overflow-hidden flex flex-col">
            <div class="relative h-[150px] court-cover">
                @if ($img)<img src="{{ $img }}" onerror="this.remove()" alt="" class="absolute inset-0 w-full h-full object-cover">@endif
                <div class="absolute inset-x-0 bottom-0 h-12 bg-gradient-to-t from-[#080B0A]/80 to-transparent"></div>
                <span class="absolute top-3 left-3 badge {{ ['active' => 'badge-green', 'pending' => 'badge-yellow', 'suspended' => 'badge-red'][$v->status] }}">{{ ['active' => 'Aktif', 'pending' => 'Menunggu Persetujuan', 'suspended' => 'Ditangguhkan'][$v->status] }}</span>
            </div>
            <div class="p-5 flex-1 flex flex-col">
                <h3 class="text-base font-bold text-white truncate">{{ $v->name }}</h3>
                <p class="text-xs text-content-secondary mt-1 flex items-center gap-1.5"><i data-lucide="map-pin" class="w-3.5 h-3.5 text-brand-primary"></i>{{ $v->city }}</p>
                <div class="flex items-center gap-4 text-xs text-content-secondary mt-3">
                    <span>{{ $v->courts_count }} lapangan</span>
                    <span class="inline-flex items-center gap-1"><i data-lucide="star" class="w-3.5 h-3.5 text-yellow-400 fill-yellow-400"></i>{{ $v->reviews_avg_rating ? number_format($v->reviews_avg_rating, 1) : '-' }}</span>
                </div>
                <div class="flex gap-2 mt-5 pt-4 border-t border-white/[0.09]">
                    <a href="{{ route('owner.venues.edit', $v) }}" class="flex-1 h-10 rounded-full liquid-btn-glass text-sm font-semibold text-white inline-flex items-center justify-center gap-2"><i data-lucide="pencil" class="w-4 h-4"></i> Kelola</a>
                    @if ($v->status === 'active')<a href="{{ route('venues.show', $v) }}" class="h-10 px-4 rounded-full liquid-btn-glass text-sm font-semibold text-white inline-flex items-center" aria-label="Lihat"><i data-lucide="external-link" class="w-4 h-4"></i></a>@endif
                    <form method="POST" action="{{ route('owner.venues.destroy', $v) }}" onsubmit="return confirm('Hapus tempat ini beserta seluruh lapangannya?')">@csrf @method('DELETE')
                        <button aria-label="Hapus" class="h-10 w-10 rounded-full btn-danger inline-flex items-center justify-center"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-span-full glass-card rounded-2xl py-14 text-center">
            <p class="text-white font-semibold mb-1">Belum ada tempat olahraga</p>
            <p class="text-xs text-content-secondary mb-4">Daftarkan tempat pertama Anda untuk mulai menerima reservasi.</p>
            <a href="{{ route('owner.venues.create') }}" class="inline-block px-5 py-2.5 rounded-full liquid-btn-primary text-brand-onAccent text-xs font-bold">Tambah Tempat</a>
        </div>
    @endforelse
</div>
@endsection
