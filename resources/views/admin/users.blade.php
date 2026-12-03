@extends('layouts.dashboard')
@section('title', 'Pengguna')
@section('heading', 'Manajemen Pengguna')

@section('content')
<form method="GET" class="glass-card rounded-[20px] p-4 flex flex-wrap gap-3 items-end mb-6">
    <div class="flex-1 min-w-[200px]"><label class="sb-label">Cari</label><input name="q" value="{{ $filters['q'] ?? '' }}" class="sb-input" placeholder="Nama atau email"></div>
    <div><label class="sb-label">Role</label><select name="role" class="sb-select !w-44"><option value="">Semua</option>@foreach (['admin' => 'Administrator', 'owner' => 'Pemilik', 'customer' => 'Pelanggan'] as $k => $l)<option value="{{ $k }}" @selected(($filters['role'] ?? '') === $k)>{{ $l }}</option>@endforeach</select></div>
    <button class="h-[44px] px-6 rounded-full liquid-btn-glass text-xs font-semibold text-white">Terapkan</button>
</form>

<details class="glass-card rounded-[20px] mb-6 group" @if ($errors->any()) open @endif>
    <summary class="cursor-pointer px-5 py-4 text-sm font-bold text-white flex items-center gap-2 list-none"><i data-lucide="user-plus" class="w-4 h-4 text-brand-primary"></i> Tambah Pengguna Baru</summary>
    <form method="POST" action="{{ route('admin.users.store') }}" class="grid md:grid-cols-5 gap-3 items-end px-5 pb-5">
        @csrf
        <div><label class="sb-label">Nama</label><input name="name" value="{{ old('name') }}" class="sb-input" required>@error('name')<p class="sb-error">{{ $message }}</p>@enderror</div>
        <div><label class="sb-label">Email</label><input type="email" name="email" value="{{ old('email') }}" class="sb-input" required>@error('email')<p class="sb-error">{{ $message }}</p>@enderror</div>
        <div><label class="sb-label">Telepon</label><input name="phone" value="{{ old('phone') }}" class="sb-input"></div>
        <div><label class="sb-label">Role</label><select name="role" class="sb-select"><option value="customer">Pelanggan</option><option value="owner">Pemilik</option><option value="admin">Administrator</option></select></div>
        <div><label class="sb-label">Kata Sandi</label><input type="password" name="password" class="sb-input" required>@error('password')<p class="sb-error">{{ $message }}</p>@enderror</div>
        <div class="md:col-span-5"><button class="h-11 px-6 rounded-full liquid-btn-primary text-brand-onAccent text-sm font-bold">Simpan Pengguna</button></div>
    </form>
</details>

<div class="glass-card rounded-[20px] p-2 sm:p-4 overflow-x-auto">
    <table class="sb-table">
        <thead><tr><th>Nama</th><th>Email</th><th>Telepon</th><th>Role</th><th>Status</th><th>Bergabung</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
        @foreach ($users as $u)
            <tr>
                <td class="font-semibold text-white">{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->phone ?: '-' }}</td>
                <td><span class="badge {{ ['admin' => 'badge-red', 'owner' => 'badge-blue', 'customer' => 'badge-gray'][$u->role] }}">{{ $u->roleLabel() }}</span></td>
                <td><span class="badge {{ $u->is_active ? 'badge-green' : 'badge-red' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                <td class="whitespace-nowrap">{{ $u->created_at->format('d M Y') }}</td>
                <td>
                    @if ($u->id !== auth()->id())
                    <div class="flex justify-end gap-1.5">
                        <form method="POST" action="{{ route('admin.users.toggle', $u) }}">@csrf @method('PATCH')<button class="btn-sm liquid-btn-glass text-white">{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini beserta datanya?')">@csrf @method('DELETE')<button class="btn-sm btn-danger" aria-label="Hapus"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button></form>
                    </div>
                    @else <span class="block text-right text-xs text-content-muted">Anda</span> @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
{{ $users->links() }}
@endsection
