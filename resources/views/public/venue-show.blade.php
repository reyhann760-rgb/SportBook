@extends('layouts.app')
@section('title', $venue->name)

@section('content')
@php
    $img = $venue->imageUrl();
    $courtsData = $venue->courts->map(fn ($c) => ['id' => $c->id, 'name' => $c->name, 'price' => $c->price_per_hour])->values();
@endphp
<section class="relative max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <a href="{{ route('venues.index') }}" class="inline-flex items-center gap-2 px-4 h-9 rounded-full liquid-btn-glass text-xs font-semibold text-content-secondary hover:text-white mb-6"><i data-lucide="arrow-left" class="w-3.5 h-3.5"></i> Kembali ke daftar lapangan</a>

    @if ($venue->status !== 'active')
        <div class="mb-6 px-4 py-3 rounded-2xl badge-yellow border text-sm font-semibold">Tempat ini berstatus <b>{{ $venue->status }}</b> dan belum tampil untuk publik.</div>
    @endif

    <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-6">
            <div class="glass-card rounded-[20px] overflow-hidden">
                <div class="relative h-[280px] sm:h-[360px] court-cover">
                    <div class="absolute inset-0 flex items-center justify-center opacity-50">@include('partials.sport-icon', ['icon' => $venue->courts->first()?->category?->icon ?? 'other', 'size' => 'w-24 h-24'])</div>
                    @if ($img) <img src="{{ $img }}" alt="{{ $venue->name }}" onerror="this.remove()" class="absolute inset-0 w-full h-full object-cover"> @endif
                    <div class="absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-[#080B0A]/85 to-transparent"></div>
                    <div class="absolute top-4 right-4 glass-badge px-3 py-1.5 rounded-[10px] flex items-center gap-1.5">
                        <i data-lucide="star" class="w-4 h-4 text-yellow-400 fill-yellow-400"></i>
                        <span class="text-sm font-bold tabular-nums">{{ $avg ?: 'Baru' }}</span>
                        <span class="text-[11px] text-content-secondary">({{ $reviews->count() }})</span>
                    </div>
                </div>
                <div class="p-6">
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white">{{ $venue->name }}</h1>
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 mt-3 text-sm text-content-secondary">
                        <span class="inline-flex items-center gap-1.5"><i data-lucide="map-pin" class="w-4 h-4 text-brand-primary"></i>{{ $venue->address }}, {{ $venue->city }}</span>
                        <span class="inline-flex items-center gap-1.5"><i data-lucide="clock" class="w-4 h-4 text-brand-primary"></i>{{ sprintf('%02d:00 - %02d:00', $venue->open_hour, $venue->close_hour) }}</span>
                        @if ($venue->phone) <span class="inline-flex items-center gap-1.5"><i data-lucide="phone" class="w-4 h-4 text-brand-primary"></i>{{ $venue->phone }}</span> @endif
                    </div>
                    @if ($venue->description) <p class="text-sm text-content-secondary leading-relaxed mt-5">{{ $venue->description }}</p> @endif

                    @if (count($venue->facilityList()))
                        <div class="flex flex-wrap gap-2 mt-5">
                            @foreach ($venue->facilityList() as $f)
                                <span class="inline-flex items-center gap-1.5 px-3 h-8 rounded-full text-xs font-semibold text-gray-200 liquid-btn-glass"><i data-lucide="check" class="w-3.5 h-3.5 text-brand-primary"></i>{{ $f }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="glass-card rounded-[20px] p-6">
                <h2 class="text-lg font-bold text-white mb-4">Daftar Lapangan</h2>
                <div class="grid sm:grid-cols-2 gap-3">
                    @forelse ($venue->courts as $c)
                        <div class="flex items-center justify-between gap-3 p-4 rounded-2xl bg-white/[0.04] border border-white/10">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-9 h-9 flex items-center justify-center shrink-0">@include('partials.sport-icon', ['icon' => $c->category->icon])</div>
                                <div class="min-w-0"><p class="text-sm font-bold text-white truncate">{{ $c->name }}</p><p class="text-xs text-content-secondary">{{ $c->category->name }}</p></div>
                            </div>
                            <span class="text-sm font-bold text-brand-primary tabular-nums whitespace-nowrap">{{ \App\Support\Rupiah::format($c->price_per_hour) }}<span class="text-[11px] text-content-secondary font-medium"> /jam</span></span>
                        </div>
                    @empty
                        <p class="text-sm text-content-secondary">Belum ada lapangan aktif.</p>
                    @endforelse
                </div>
            </div>

            <div class="glass-card rounded-[20px] p-6">
                <h2 class="text-lg font-bold text-white mb-4">Ulasan Pelanggan</h2>
                <div class="space-y-4">
                    @forelse ($reviews as $r)
                        <div class="pb-4 border-b border-white/[0.09] last:border-0 last:pb-0">
                            <div class="flex items-center justify-between">
                                <p class="text-sm font-bold text-white">{{ $r->user->name }}</p>
                                <div class="flex gap-0.5">@for ($i = 1; $i <= 5; $i++) <i data-lucide="star" class="w-3.5 h-3.5 {{ $i <= $r->rating ? 'text-yellow-400 fill-yellow-400' : 'text-white/20' }}"></i> @endfor</div>
                            </div>
                            @if ($r->comment) <p class="text-sm text-content-secondary mt-1">{{ $r->comment }}</p> @endif
                            <p class="text-[11px] text-content-muted mt-1">{{ $r->created_at->translatedFormat('d F Y') }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-content-secondary">Belum ada ulasan.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Panel Booking --}}
        <aside class="lg:col-span-1">
            <div class="liquid-floating-pill rounded-[24px] p-6 lg:sticky lg:top-24">
                <h2 class="text-lg font-bold text-white">Pesan Lapangan</h2>
                <p class="text-xs text-content-secondary mt-1 mb-5">Pilih lapangan, tanggal, dan jam bermain.</p>

                @guest
                    <p class="text-sm text-content-secondary mb-4">Silakan masuk sebagai pelanggan untuk melakukan reservasi.</p>
                    <a href="{{ route('login') }}" class="h-11 w-full rounded-full liquid-btn-primary text-brand-onAccent text-sm font-bold inline-flex items-center justify-center">Login untuk Booking</a>
                @else
                    @if (! auth()->user()->isCustomer())
                        <p class="text-sm text-content-secondary">Akun {{ auth()->user()->roleLabel() }} tidak dapat melakukan reservasi. Gunakan akun pelanggan.</p>
                    @elseif ($venue->status !== 'active' || $venue->courts->isEmpty())
                        <p class="text-sm text-content-secondary">Reservasi belum tersedia untuk tempat ini.</p>
                    @else
                        <form method="POST" action="{{ route('bookings.store', $venue) }}" id="booking-form" class="space-y-5">
                            @csrf
                            <input type="hidden" name="start_hour" id="start_hour" value="{{ old('start_hour') }}">

                            <div>
                                <label class="sb-label">Lapangan</label>
                                <div class="space-y-2">
                                    @foreach ($venue->courts as $i => $c)
                                        <label class="block cursor-pointer">
                                            <input type="radio" name="court_id" value="{{ $c->id }}" class="court-radio sr-only" @checked(old('court_id', $venue->courts->first()->id) == $c->id)>
                                            <div class="court-card flex items-center justify-between px-4 py-3 rounded-xl border border-white/12 bg-white/[0.04] transition-all">
                                                <span class="text-sm font-semibold text-white">{{ $c->name }}</span>
                                                <span class="text-xs font-bold text-brand-primary tabular-nums">{{ \App\Support\Rupiah::format($c->price_per_hour) }}/jam</span>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                                @error('court_id') <p class="sb-error">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="sb-label" for="play_date">Tanggal Main</label>
                                <input type="date" name="play_date" id="play_date" class="sb-input" min="{{ now()->toDateString() }}" value="{{ old('play_date', now()->toDateString()) }}" required>
                                @error('play_date') <p class="sb-error">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="sb-label">Jam Mulai</label>
                                <div id="slots" class="grid grid-cols-3 gap-2"><p class="col-span-3 text-xs text-content-muted">Memuat jadwal...</p></div>
                                @error('start_hour') <p class="sb-error">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="sb-label" for="duration">Durasi</label>
                                <select name="duration" id="duration" class="sb-select">
                                    @foreach ([1, 2, 3, 4] as $d) <option value="{{ $d }}" @selected(old('duration', 1) == $d)>{{ $d }} jam</option> @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="sb-label" for="notes">Catatan (opsional)</label>
                                <input type="text" name="notes" id="notes" class="sb-input" maxlength="200" value="{{ old('notes') }}" placeholder="Mis. sewa raket / bola">
                            </div>

                            <div class="flex items-center justify-between pt-4 border-t border-white/10">
                                <div><span class="block text-[11px] text-content-secondary">Total Biaya</span><span id="total" class="text-lg font-bold text-brand-primary tabular-nums">Rp 0</span></div>
                                <button type="submit" id="submit-btn" class="px-6 h-11 rounded-full liquid-btn-primary text-brand-onAccent text-sm font-bold">Lanjut Bayar</button>
                            </div>
                        </form>
                    @endif
                @endguest
            </div>
        </aside>
    </div>
</section>
@endsection

@push('scripts')
@auth
@if (auth()->user()->isCustomer() && $venue->status === 'active' && $venue->courts->isNotEmpty())
<script>
(() => {
    const courts = @json($courtsData);
    const slotsUrl = (id) => @json(url('/courts')) + '/' + id + '/slots';
    const dateEl = document.getElementById('play_date');
    const slotsEl = document.getElementById('slots');
    const hourEl = document.getElementById('start_hour');
    const durEl = document.getElementById('duration');
    const totalEl = document.getElementById('total');
    let hours = [], closeHour = 24, selected = hourEl.value ? parseInt(hourEl.value) : null;

    const rp = (n) => 'Rp ' + n.toLocaleString('id-ID');
    const courtId = () => document.querySelector('input[name=court_id]:checked').value;
    const price = () => courts.find(c => c.id == courtId()).price;

    function rangeFree(start, dur) {
        if (start + dur > closeHour) return false;
        for (let h = start; h < start + dur; h++) {
            const s = hours.find(x => x.hour === h);
            if (!s || !s.available) return false;
        }
        return true;
    }
    function render() {
        slotsEl.innerHTML = '';
        const dur = parseInt(durEl.value);
        hours.forEach(s => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'slot-chip' + (selected === s.hour ? ' selected' : '');
            b.textContent = String(s.hour).padStart(2, '0') + ':00';
            b.disabled = !s.available;
            b.onclick = () => { selected = s.hour; hourEl.value = s.hour; render(); };
            slotsEl.appendChild(b);
        });
        if (!hours.length) slotsEl.innerHTML = '<p class="col-span-3 text-xs text-content-muted">Tidak ada slot.</p>';
        if (selected !== null && !rangeFree(selected, dur)) { selected = null; hourEl.value = ''; }
        totalEl.textContent = selected !== null ? rp(price() * dur) : rp(0);
        document.getElementById('submit-btn').disabled = selected === null;
        document.getElementById('submit-btn').style.opacity = selected === null ? .5 : 1;
        // tandai slot yang dipilih bersama durasinya
        if (selected !== null) [...slotsEl.children].forEach((el, i) => { const h = hours[i].hour; if (h >= selected && h < selected + dur) el.classList.add('selected'); });
    }
    async function load() {
        slotsEl.innerHTML = '<p class="col-span-3 text-xs text-content-muted">Memuat jadwal...</p>';
        try {
            const r = await fetch(slotsUrl(courtId()) + '?date=' + dateEl.value, { headers: { Accept: 'application/json' } });
            const j = await r.json();
            hours = j.hours; closeHour = j.close_hour;
        } catch (e) { hours = []; }
        render();
    }
    document.querySelectorAll('input[name=court_id]').forEach(el => el.addEventListener('change', () => { selected = null; hourEl.value = ''; load(); }));
    dateEl.addEventListener('change', () => { selected = null; hourEl.value = ''; load(); });
    durEl.addEventListener('change', render);
    load();
})();
</script>
@endif
@endauth
@endpush
