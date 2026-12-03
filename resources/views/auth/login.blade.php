@extends('layouts.auth')
@section('title', 'Login')

@section('content')
<h1 class="text-2xl font-extrabold tracking-tight text-white">Selamat datang kembali</h1>
<p class="text-sm text-content-secondary mt-1 mb-6">Masuk untuk memesan dan mengelola reservasi.</p>

<form method="POST" action="{{ route('login.attempt') }}" class="space-y-4">
    @csrf
    <div>
        <label class="sb-label" for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}" class="sb-input" placeholder="nama@email.com" required autofocus>
        @error('email') <p class="sb-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="sb-label" for="password">Kata Sandi</label>
        <input id="password" type="password" name="password" class="sb-input" placeholder="••••••••" required>
        @error('password') <p class="sb-error">{{ $message }}</p> @enderror
    </div>
    <label class="flex items-center gap-2 text-xs text-content-secondary cursor-pointer"><input type="checkbox" name="remember" class="accent-[#2EE57D]"> Ingat saya</label>
    <button class="w-full h-12 rounded-full liquid-btn-primary text-brand-onAccent text-sm font-bold">Masuk</button>
</form>

<p class="text-sm text-content-secondary text-center mt-6">Belum punya akun? <a href="{{ route('register') }}" class="text-brand-primary font-bold hover:underline">Daftar sekarang</a></p>

<div class="mt-6 pt-5 border-t border-white/10">
    <p class="text-[11px] font-semibold text-content-muted uppercase tracking-wider mb-2">Akun demo (password: <span class="text-white">password</span>)</p>
    <div class="grid grid-cols-3 gap-2">
        @foreach ([['Admin', 'admin@sportbook.test'], ['Pemilik', 'owner@sportbook.test'], ['Pelanggan', 'customer@sportbook.test']] as [$l, $e])
            <button type="button" onclick="document.getElementById('email').value='{{ $e }}';document.getElementById('password').value='password'" class="h-9 rounded-full liquid-btn-glass text-xs font-semibold text-white">{{ $l }}</button>
        @endforeach
    </div>
</div>
@endsection
