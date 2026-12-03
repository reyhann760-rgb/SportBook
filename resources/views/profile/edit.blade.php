@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
<section class="max-w-[680px] mx-auto px-4 sm:px-6 py-8">
    <h1 class="text-2xl sm:text-[32px] font-extrabold tracking-tight text-white">Profil <span class="text-content-secondary font-bold">Saya</span></h1>
    <p class="text-xs sm:text-sm text-content-secondary mt-1">{{ $user->roleLabel() }}</p>
    <form method="POST" action="{{ route('profile.update') }}" class="glass-card rounded-[24px] p-7 mt-6 space-y-4">
        @csrf @method('PUT')
        <div><label class="sb-label">Nama</label><input name="name" value="{{ old('name', $user->name) }}" class="sb-input" required>@error('name')<p class="sb-error">{{ $message }}</p>@enderror</div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div><label class="sb-label">Email</label><input type="email" name="email" value="{{ old('email', $user->email) }}" class="sb-input" required>@error('email')<p class="sb-error">{{ $message }}</p>@enderror</div>
            <div><label class="sb-label">No. Telepon</label><input name="phone" value="{{ old('phone', $user->phone) }}" class="sb-input">@error('phone')<p class="sb-error">{{ $message }}</p>@enderror</div>
        </div>
        <div class="pt-4 border-t border-white/10">
            <p class="text-xs font-semibold text-content-secondary mb-3">Ubah kata sandi (opsional)</p>
            <div class="space-y-4">
                <div><label class="sb-label">Kata Sandi Saat Ini</label><input type="password" name="current_password" class="sb-input">@error('current_password')<p class="sb-error">{{ $message }}</p>@enderror</div>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div><label class="sb-label">Kata Sandi Baru</label><input type="password" name="password" class="sb-input">@error('password')<p class="sb-error">{{ $message }}</p>@enderror</div>
                    <div><label class="sb-label">Ulangi Kata Sandi Baru</label><input type="password" name="password_confirmation" class="sb-input"></div>
                </div>
            </div>
        </div>
        <button class="h-11 px-7 rounded-full liquid-btn-primary text-brand-onAccent text-sm font-bold">Simpan Perubahan</button>
    </form>
</section>
@endsection
