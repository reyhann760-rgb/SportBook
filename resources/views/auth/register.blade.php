@extends('layouts.auth')
@section('title', 'Daftar')

@section('content')
@php $role = old('role', request('role') === 'owner' ? 'owner' : 'customer'); @endphp
<h1 class="text-2xl font-extrabold tracking-tight text-white">Buat akun SportBook</h1>
<p class="text-sm text-content-secondary mt-1 mb-6">Gratis dan hanya butuh satu menit.</p>

<form method="POST" action="{{ route('register.store') }}" class="space-y-4">
    @csrf
    <div>
        <label class="sb-label">Saya ingin mendaftar sebagai</label>
        <div class="grid grid-cols-2 gap-2">
            @foreach (['customer' => ['Pelanggan', 'Booking lapangan'], 'owner' => ['Pemilik', 'Kelola lapangan']] as $k => [$t, $d])
                <label class="cursor-pointer">
                    <input type="radio" name="role" value="{{ $k }}" class="pay-radio sr-only" @checked($role === $k)>
                    <div class="pay-card rounded-xl border border-white/12 bg-white/[0.04] px-4 py-3 transition-all">
                        <p class="text-sm font-bold text-white">{{ $t }}</p><p class="text-[11px] text-content-secondary">{{ $d }}</p>
                    </div>
                </label>
            @endforeach
        </div>
        @error('role') <p class="sb-error">{{ $message }}</p> @enderror
    </div>
    <div>
        <label class="sb-label" for="name">Nama Lengkap</label>
        <input id="name" name="name" value="{{ old('name') }}" class="sb-input" required>
        @error('name') <p class="sb-error">{{ $message }}</p> @enderror
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label class="sb-label" for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="sb-input" required>
            @error('email') <p class="sb-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="sb-label" for="phone">No. Telepon</label>
            <input id="phone" name="phone" value="{{ old('phone') }}" class="sb-input" placeholder="08xxxxxxxxxx">
            @error('phone') <p class="sb-error">{{ $message }}</p> @enderror
        </div>
    </div>
    <div class="grid sm:grid-cols-2 gap-4">
        <div>
            <label class="sb-label" for="password">Kata Sandi</label>
            <input id="password" type="password" name="password" class="sb-input" required>
            @error('password') <p class="sb-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label class="sb-label" for="password_confirmation">Ulangi Kata Sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="sb-input" required>
        </div>
    </div>
    <button class="w-full h-12 rounded-full liquid-btn-primary text-brand-onAccent text-sm font-bold">Daftar</button>
</form>
<p class="text-sm text-content-secondary text-center mt-6">Sudah punya akun? <a href="{{ route('login') }}" class="text-brand-primary font-bold hover:underline">Masuk</a></p>
@endsection
