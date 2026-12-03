@extends('layouts.dashboard')
@section('title', 'Kategori')
@section('heading', 'Kategori Olahraga')

@section('content')
<form method="POST" action="{{ route('admin.categories.store') }}" class="glass-card rounded-[20px] p-5 grid md:grid-cols-12 gap-3 items-end mb-6">
    @csrf
    <div class="md:col-span-6"><label class="sb-label">Nama Kategori Baru</label><input name="name" value="{{ old('name') }}" class="sb-input" placeholder="mis. Renang" required>@error('name')<p class="sb-error">{{ $message }}</p>@enderror</div>
    <div class="md:col-span-4"><label class="sb-label">Ikon</label><select name="icon" class="sb-select">@foreach ($icons as $i)<option value="{{ $i }}">{{ $i }}</option>@endforeach</select></div>
    <div class="md:col-span-2"><button class="w-full h-[44px] rounded-full liquid-btn-primary text-brand-onAccent text-xs font-bold">Tambah</button></div>
</form>

<div class="glass-card rounded-[20px] p-5 space-y-3">
    @foreach ($categories as $c)
        <div class="flex flex-wrap md:flex-nowrap gap-3 items-center p-3 rounded-2xl bg-white/[0.04] border border-white/10">
            <div class="w-10 h-10 flex items-center justify-center">@include('partials.sport-icon', ['icon' => $c->icon])</div>
            <form method="POST" action="{{ route('admin.categories.update', $c) }}" class="flex-1 flex flex-wrap md:flex-nowrap gap-3 items-center">
                @csrf @method('PUT')
                <input name="name" value="{{ $c->name }}" class="sb-input flex-1 min-w-[160px]" required>
                <select name="icon" class="sb-select !w-40">@foreach ($icons as $i)<option value="{{ $i }}" @selected($c->icon === $i)>{{ $i }}</option>@endforeach</select>
                <span class="text-xs text-content-secondary whitespace-nowrap">{{ $c->courts_count }} lapangan</span>
                <button class="btn-sm liquid-btn-glass text-white">Simpan</button>
            </form>
            <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button class="btn-sm btn-danger" aria-label="Hapus"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button></form>
        </div>
    @endforeach
</div>
@endsection
