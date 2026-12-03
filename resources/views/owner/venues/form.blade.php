@extends('layouts.dashboard')
@php $editing = $venue->exists; @endphp
@section('title', $editing ? 'Kelola Tempat' : 'Tambah Tempat')
@section('heading', $editing ? 'Kelola: '.$venue->name : 'Tambah Tempat Olahraga')

@section('content')
<a href="{{ route('owner.venues.index') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-content-secondary hover:text-white mb-5"><i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali</a>

@if ($editing && $venue->status !== 'active')
    <div class="mb-6 px-4 py-3 rounded-2xl badge-yellow border text-sm font-semibold">Status: {{ $venue->status === 'pending' ? 'menunggu persetujuan administrator' : 'ditangguhkan administrator' }}. Tempat belum tampil di website publik.</div>
@endif

<form method="POST" enctype="multipart/form-data" action="{{ $editing ? route('owner.venues.update', $venue) : route('owner.venues.store') }}" class="glass-card rounded-[20px] p-7 space-y-5 mb-8">
    @csrf @if ($editing) @method('PUT') @endif
    <h2 class="text-base font-bold text-white">Informasi Tempat</h2>
    <div class="grid md:grid-cols-2 gap-4">
        <div><label class="sb-label">Nama Tempat</label><input name="name" value="{{ old('name', $venue->name) }}" class="sb-input" required>@error('name')<p class="sb-error">{{ $message }}</p>@enderror</div>
        <div><label class="sb-label">Kota / Wilayah</label><input name="city" value="{{ old('city', $venue->city) }}" class="sb-input" placeholder="Jakarta Selatan" required>@error('city')<p class="sb-error">{{ $message }}</p>@enderror</div>
        <div class="md:col-span-2"><label class="sb-label">Alamat Lengkap</label><input name="address" value="{{ old('address', $venue->address) }}" class="sb-input" required>@error('address')<p class="sb-error">{{ $message }}</p>@enderror</div>
        <div><label class="sb-label">Telepon</label><input name="phone" value="{{ old('phone', $venue->phone) }}" class="sb-input">@error('phone')<p class="sb-error">{{ $message }}</p>@enderror</div>
        <div class="grid grid-cols-2 gap-3">
            <div><label class="sb-label">Jam Buka</label><select name="open_hour" class="sb-select">@for ($h = 0; $h <= 23; $h++)<option value="{{ $h }}" @selected(old('open_hour', $venue->open_hour) == $h)>{{ sprintf('%02d:00', $h) }}</option>@endfor</select></div>
            <div><label class="sb-label">Jam Tutup</label><select name="close_hour" class="sb-select">@for ($h = 1; $h <= 24; $h++)<option value="{{ $h }}" @selected(old('close_hour', $venue->close_hour) == $h)>{{ sprintf('%02d:00', $h) }}</option>@endfor</select>@error('close_hour')<p class="sb-error">{{ $message }}</p>@enderror</div>
        </div>
        <div class="md:col-span-2"><label class="sb-label">Deskripsi</label><textarea name="description" rows="3" class="sb-textarea">{{ old('description', $venue->description) }}</textarea>@error('description')<p class="sb-error">{{ $message }}</p>@enderror</div>
        <div class="md:col-span-2"><label class="sb-label">Fasilitas (pisahkan dengan koma)</label><input name="facilities" value="{{ old('facilities', $venue->facilities) }}" class="sb-input" placeholder="Parkir, Toilet, Mushola, Kantin">@error('facilities')<p class="sb-error">{{ $message }}</p>@enderror</div>
        <div class="md:col-span-2">
            <label class="sb-label">Foto Utama (maks. 3 MB)</label>
            @if ($editing && $venue->imageUrl()) <img src="{{ $venue->imageUrl() }}" alt="" class="h-24 rounded-xl mb-3 border border-white/10" onerror="this.remove()"> @endif
            <input type="file" name="image" accept="image/*" class="sb-input file:mr-4 file:rounded-full file:border-0 file:bg-brand-primary file:text-brand-onAccent file:font-bold file:px-4 file:py-1.5 file:text-xs">
            @error('image')<p class="sb-error">{{ $message }}</p>@enderror
        </div>
    </div>

    @unless ($editing)
        <div class="pt-5 border-t border-white/10">
            <h2 class="text-base font-bold text-white mb-4">Lapangan Pertama</h2>
            <div class="grid md:grid-cols-3 gap-4">
                <div><label class="sb-label">Nama Lapangan</label><input name="court_name" value="{{ old('court_name', 'Lapangan 1') }}" class="sb-input">@error('court_name')<p class="sb-error">{{ $message }}</p>@enderror</div>
                <div><label class="sb-label">Kategori</label><select name="category_id" class="sb-select">@foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>{{ $c->name }}</option>@endforeach</select>@error('category_id')<p class="sb-error">{{ $message }}</p>@enderror</div>
                <div><label class="sb-label">Harga / Jam (Rp)</label><input type="number" name="price_per_hour" value="{{ old('price_per_hour', 80000) }}" min="1000" step="1000" class="sb-input">@error('price_per_hour')<p class="sb-error">{{ $message }}</p>@enderror</div>
            </div>
        </div>
    @endunless

    <button class="h-11 px-7 rounded-full liquid-btn-primary text-brand-onAccent text-sm font-bold">{{ $editing ? 'Simpan Perubahan' : 'Buat Tempat' }}</button>
</form>

@if ($editing)
<div class="glass-card rounded-[20px] p-7">
    <h2 class="text-base font-bold text-white mb-4">Lapangan di Tempat Ini</h2>
    <div class="space-y-3 mb-6">
        @forelse ($venue->courts as $c)
            <form method="POST" action="{{ route('owner.courts.update', $c) }}" class="grid md:grid-cols-12 gap-3 items-end p-4 rounded-2xl bg-white/[0.04] border border-white/10">
                @csrf @method('PUT')
                <div class="md:col-span-3"><label class="sb-label">Nama</label><input name="name" value="{{ $c->name }}" class="sb-input" required></div>
                <div class="md:col-span-3"><label class="sb-label">Kategori</label><select name="category_id" class="sb-select">@foreach ($categories as $cat)<option value="{{ $cat->id }}" @selected($c->category_id == $cat->id)>{{ $cat->name }}</option>@endforeach</select></div>
                <div class="md:col-span-2"><label class="sb-label">Harga / Jam</label><input type="number" name="price_per_hour" value="{{ $c->price_per_hour }}" min="1000" step="1000" class="sb-input" required></div>
                <label class="md:col-span-2 flex items-center gap-2 text-xs text-content-secondary h-[46px]"><input type="checkbox" name="is_active" value="1" class="accent-[#2EE57D]" @checked($c->is_active)> Aktif</label>
                <div class="md:col-span-2 flex gap-2">
                    <button class="btn-sm liquid-btn-glass text-white flex-1 justify-center">Simpan</button>
                    <button type="submit" form="del-court-{{ $c->id }}" aria-label="Hapus" class="btn-sm btn-danger" onclick="return confirm('Hapus lapangan ini?')"><i data-lucide="trash-2" class="w-4 h-4"></i></button>
                </div>
            </form>
            <form id="del-court-{{ $c->id }}" method="POST" action="{{ route('owner.courts.destroy', $c) }}">@csrf @method('DELETE')</form>
        @empty
            <p class="text-sm text-content-secondary">Belum ada lapangan.</p>
        @endforelse
    </div>

    <form method="POST" action="{{ route('owner.courts.store', $venue) }}" class="grid md:grid-cols-12 gap-3 items-end pt-5 border-t border-white/10">
        @csrf
        <div class="md:col-span-4"><label class="sb-label">Nama Lapangan Baru</label><input name="name" class="sb-input" placeholder="Lapangan 2" required></div>
        <div class="md:col-span-3"><label class="sb-label">Kategori</label><select name="category_id" class="sb-select">@foreach ($categories as $cat)<option value="{{ $cat->id }}">{{ $cat->name }}</option>@endforeach</select></div>
        <div class="md:col-span-3"><label class="sb-label">Harga / Jam</label><input type="number" name="price_per_hour" min="1000" step="1000" value="80000" class="sb-input" required></div>
        <div class="md:col-span-2"><button class="w-full h-[46px] rounded-full liquid-btn-primary text-brand-onAccent text-sm font-bold">Tambah</button></div>
    </form>
</div>
@endif
@endsection
