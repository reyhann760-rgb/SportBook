<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Support\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function range(Request $request): array
    {
        $data = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        return [
            $data['from'] ?? now()->startOfMonth()->toDateString(),
            $data['to'] ?? now()->toDateString(),
        ];
    }

    private function build(Request $request, string $title, ?int $ownerId)
    {
        [$from, $to] = $this->range($request);

        $rows = Booking::with(['user', 'court.venue', 'court.category', 'payment'])
            ->whereBetween('play_date', [$from, $to])
            ->when($ownerId, fn ($q) => $q->whereHas('court.venue', fn ($v) => $v->where('owner_id', $ownerId)))
            ->orderBy('play_date')->orderBy('start_hour')
            ->get();

        $summary = [
            'total' => $rows->count(),
            'completed' => $rows->where('status', 'completed')->count(),
            'cancelled' => $rows->where('status', 'cancelled')->count(),
            'revenue' => (int) $rows->filter(fn ($b) => $b->payment?->status === 'paid')->sum('total_price'),
        ];

        return Pdf::download('pdf.report', [
            'title' => $title,
            'from' => $from,
            'to' => $to,
            'rows' => $rows,
            'summary' => $summary,
            'printedBy' => $request->user()->name,
        ], 'laporan-sportbook-'.$from.'-sd-'.$to.'.pdf');
    }

    public function owner(Request $request)
    {
        return $this->build($request, 'Laporan Reservasi - '.$request->user()->name, $request->user()->id);
    }

    public function admin(Request $request)
    {
        return $this->build($request, 'Laporan Reservasi Seluruh Platform SportBook', null);
    }
}
