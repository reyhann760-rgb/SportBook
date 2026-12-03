<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    @page { margin: 28px 32px; }
    body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #111827; }
    .head { border-bottom: 3px solid #2EE57D; padding-bottom: 10px; margin-bottom: 14px; }
    .brand { font-size: 20px; font-weight: bold; color: #15803d; }
    h1 { font-size: 14px; margin: 6px 0 2px; }
    .muted { color: #6b7280; }
    .sum { width: 100%; border-collapse: separate; border-spacing: 6px 0; margin: 0 -6px 14px; }
    .sum td { background: #f0fdf4; border: 1px solid #bbf7d0; padding: 8px 10px; text-align: center; }
    .sum b { display: block; font-size: 14px; color: #15803d; }
    table.data { width: 100%; border-collapse: collapse; }
    table.data th { background: #052e16; color: #fff; padding: 6px 5px; text-align: left; font-size: 9px; }
    table.data td { border-bottom: 1px solid #e5e7eb; padding: 5px; vertical-align: top; }
    table.data tr:nth-child(even) td { background: #f9fafb; }
    .r { text-align: right; }
    .foot { margin-top: 12px; font-size: 9px; color: #6b7280; }
</style>
</head>
<body>
<div class="head">
    <div class="brand">SportBook</div>
    <h1>{{ $title }}</h1>
    <div class="muted">Periode {{ \Illuminate\Support\Carbon::parse($from)->format('d/m/Y') }} s.d. {{ \Illuminate\Support\Carbon::parse($to)->format('d/m/Y') }} &middot; Dicetak {{ now()->format('d/m/Y H:i') }} oleh {{ $printedBy }}</div>
</div>

<table class="sum"><tr>
    <td>Total Reservasi<b>{{ $summary['total'] }}</b></td>
    <td>Selesai<b>{{ $summary['completed'] }}</b></td>
    <td>Dibatalkan<b>{{ $summary['cancelled'] }}</b></td>
    <td>Pendapatan (Lunas)<b>{{ \App\Support\Rupiah::format($summary['revenue']) }}</b></td>
</tr></table>

<table class="data">
    <thead><tr><th>#</th><th>Kode</th><th>Tanggal</th><th>Jam</th><th>Tempat / Lapangan</th><th>Pelanggan</th><th>Pembayaran</th><th>Status</th><th class="r">Total</th></tr></thead>
    <tbody>
    @forelse ($rows as $i => $b)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $b->code }}</td>
            <td>{{ $b->play_date->format('d/m/Y') }}</td>
            <td>{{ $b->timeLabel() }}</td>
            <td>{{ $b->court->venue->name }} - {{ $b->court->name }}</td>
            <td>{{ $b->user->name }}</td>
            <td>{{ $b->payment ? $b->payment->methodLabel().' ('.['paid' => 'Lunas', 'unpaid' => 'Belum', 'refunded' => 'Refund'][$b->payment->status].')' : '-' }}</td>
            <td>{{ $b->statusLabel() }}</td>
            <td class="r">{{ \App\Support\Rupiah::format($b->total_price) }}</td>
        </tr>
    @empty
        <tr><td colspan="9" style="text-align:center;padding:18px">Tidak ada data pada periode ini.</td></tr>
    @endforelse
    </tbody>
</table>
<div class="foot">Dokumen ini dihasilkan otomatis oleh sistem SportBook.</div>
</body>
</html>
