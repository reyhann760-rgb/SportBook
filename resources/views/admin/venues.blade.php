@extends('layouts.dashboard')
@section('title', 'Tempat Olahraga')
@section('heading', 'Tempat Olahraga')

@section('content')
<form method="GET" class="glass-card rounded-[20px] p-4 flex flex-wrap gap-3 items-end mb-6">
    <div class="flex-1 min-w-[200px]"><label class="sb-label">Cari</label><input name="q" value="{{ $filters['q'] ?? '' }}" class="sb-input" placeholder="Nama tempat"></div>
    <div><label class="sb-label">Status</label><select name="status" class="sb-select !w-44"><option value="">Semua</option>@foreach (['pending' => 'Menunggu', 'active' => 'Aktif', 'suspended' => 'Ditangguhkan'] as $k => $l)<option value="{{ $k }}" @selected(($filters['status'] ?? '') === $k)>{{ $l }}</option>@endforeach</select></div>
    <button class="h-[44px] px-6 rounded-full liquid-btn-glass text-xs font-semibold text-white">Terapkan</button>
</form>

<div class="glass-card rounded-[20px] p-2 sm:p-4 overflow-x-auto">
    <table class="sb-table">
        <thead><tr><th>Tempat</th><th>Pemilik</th><th>Kota</th><th>Lapangan</th><th>Status</th><th class="text-right">Aksi</th></tr></thead>
        <tbody>
        @forelse ($venues as $v)
            <tr>
                <td class="font-semibold text-white"><a href="{{ route('venues.show', $v) }}" class="hover:text-brand-primary">{{ $v->name }}</a></td>
                <td>{{ $v->owner->name }}</td>
                <td>{{ $v->city }}</td>
                <td>{{ $v->courts_count }}</td>
                <td><span class="badge {{ ['active' => 'badge-green', 'pending' => 'badge-yellow', 'suspended' => 'badge-red'][$v->status] }}">{{ ['active' => 'Aktif', 'pending' => 'Menunggu', 'suspended' => 'Ditangguhkan'][$v->status] }}</span></td>
                <td>
                    <div class="flex justify-end gap-1.5 flex-wrap">
                        @if ($v->status !== 'active')<form method="POST" action="{{ route('admin.venues.status', $v) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="active"><button class="btn-sm liquid-btn-primary text-brand-onAccent">{{ $v->status === 'pending' ? 'Setujui' : 'Aktifkan' }}</button></form>@endif
                        @if ($v->status === 'active')<form method="POST" action="{{ route('admin.venues.status', $v) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="suspended"><button class="btn-sm liquid-btn-glass text-white">Tangguhkan</button></form>@endif
                        <form method="POST" action="{{ route('admin.venues.destroy', $v) }}" onsubmit="return confirm('Hapus tempat ini permanen?')">@csrf @method('DELETE')<button class="btn-sm btn-danger" aria-label="Hapus"><i data-lucide="trash-2" class="w-3.5 h-3.5"></i></button></form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-content-secondary py-10">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
{{ $venues->links() }}
@endsection
