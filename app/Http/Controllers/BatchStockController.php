<?php

namespace App\Http\Controllers;

use App\Models\BatchStock;
use App\Models\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BatchStockController extends Controller
{
    /**
     * Tentukan rentang tanggal berdasarkan filter periode (Semua, Mingguan, Bulanan).
     */
    private function resolvePeriod(Request $request): array
    {
        $period = in_array($request->period, ['weekly', 'monthly'], true)
            ? $request->period
            : 'all';

        $defaultWeek = now()->format('o-\WW');
        $defaultMonth = now()->format('Y-m');

        $weekInput = $request->filled('week') && preg_match('/^(\d{4})-W(\d{2})$/', $request->week)
            ? $request->week
            : $defaultWeek;

        $monthInput = $request->filled('month') && preg_match('/^(\d{4})-(\d{2})$/', $request->month)
            ? $request->month
            : $defaultMonth;

        $start = null;
        $end = null;
        $label = 'Semua Periode';

        if ($period === 'weekly' && preg_match('/^(\d{4})-W(\d{2})$/', $weekInput, $matches)) {
            $start = Carbon::now()
                ->setISODate((int) $matches[1], (int) $matches[2])
                ->startOfWeek(Carbon::MONDAY);
            $end = $start->copy()->endOfWeek(Carbon::SUNDAY);
            $label = 'Mingguan (' . $start->format('d/m/Y') . ' - ' . $end->format('d/m/Y') . ')';
        } elseif ($period === 'monthly' && preg_match('/^(\d{4})-(\d{2})$/', $monthInput, $matches)) {
            $start = Carbon::createFromDate((int) $matches[1], (int) $matches[2], 1)->startOfMonth();
            $end = $start->copy()->endOfMonth();
            $label = 'Bulanan (' . $start->translatedFormat('F Y') . ')';
        }

        return [
            'period' => $period,
            'week'   => $weekInput,
            'month'  => $monthInput,
            'start'  => $start,
            'end'    => $end,
            'label'  => $label,
        ];
    }

    private function baseQuery(Request $request)
    {
        $today = now()->toDateString();
        $limit = now()->addDays(30)->toDateString();
        $periodInfo = $this->resolvePeriod($request);

        $base = BatchStock::query()
            ->with('item.unit')
            ->selectRaw('
                item_id,
                SUM(qty_avb) as total_stock,
                SUM(qty_in) as total_qty_in,
                COUNT(*) as total_batch,
                MIN(CASE WHEN qty_avb > 0 THEN date_exp END) as nearest_expiry,
                SUM(CASE WHEN qty_avb > 0 AND date_exp IS NOT NULL AND date_exp < ? THEN 1 ELSE 0 END) as expired_batch,
                SUM(CASE WHEN qty_avb > 0 AND date_exp >= ? AND date_exp <= ? THEN 1 ELSE 0 END) as near_batch
            ', [$today, $today, $limit])
            ->groupBy('item_id');

        if ($periodInfo['start'] && $periodInfo['end']) {
            $base->whereDate('date_in', '>=', $periodInfo['start']->toDateString())
                ->whereDate('date_in', '<=', $periodInfo['end']->toDateString());
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $base->whereHas('item', fn ($q) => $q->where('name', 'like', "%{$search}%"));
        }

        if ($request->filled('storage_id')) {
            $base->whereHas('receiptDetail.receipt', fn ($q) => $q->where('storage_id', $request->storage_id));
        }

        return $base;
    }

    /**
     * Terapkan filter status (HAVING) ke query.
     */
    private function applyStatus($query, ?string $status)
    {
        switch ($status) {
            case 'tersedia':
                $query->havingRaw('SUM(qty_avb) > 0 AND expired_batch = 0 AND near_batch = 0');
                break;
            case 'habis':
                $query->havingRaw('SUM(qty_avb) <= 0');
                break;
            case 'expired':
                $query->havingRaw('expired_batch > 0');
                break;
            case 'hampir_expired':
                $query->havingRaw('near_batch > 0 AND expired_batch = 0');
                break;
        }

        return $query;
    }

    private function orderByExpiry($query)
    {
        return $query
            ->orderByRaw('MIN(CASE WHEN qty_avb > 0 THEN date_exp END) IS NULL ASC')
            ->orderByRaw('MIN(CASE WHEN qty_avb > 0 THEN date_exp END) ASC');
    }

    public function index(Request $request)
    {
        $periodInfo = $this->resolvePeriod($request);
        $base = $this->baseQuery($request);

        // Kartu ringkasan: dari semua barang pada periode terpilih (sebelum filter status)
        $all = (clone $base)->setEagerLoads([])->get();

        $summary = [
            'total'    => $all->count(),
            'tersedia' => $all->filter(fn ($s) => $s->total_stock > 0 && $s->expired_batch == 0 && $s->near_batch == 0)->count(),
            'habis'    => $all->filter(fn ($s) => $s->total_stock <= 0)->count(),
            'hampir'   => $all->filter(fn ($s) => $s->total_stock > 0 && $s->expired_batch == 0 && $s->near_batch > 0)->count(),
        ];

        $stocks = $this->orderByExpiry($this->applyStatus($base, $request->status))
            ->paginate(10)
            ->withQueryString();

        $storages = Storage::orderBy('name')->get();

        return view('admin.logistic.stock.index', compact('stocks', 'storages', 'summary', 'periodInfo'));
    }

    public function exportPdf(Request $request)
    {
        $periodInfo = $this->resolvePeriod($request);

        $stocks = $this->orderByExpiry(
            $this->applyStatus($this->baseQuery($request), $request->status)
        )->get();

        $statusLabels = [
            'tersedia'       => 'Tersedia',
            'habis'          => 'Habis',
            'expired'        => 'Expired',
            'hampir_expired' => 'Hampir Expired',
        ];

        $filters = [
            'period'  => $periodInfo['label'],
            'search'  => $request->search,
            'status'  => $statusLabels[$request->status] ?? 'Semua Status',
            'storage' => $request->filled('storage_id')
                ? optional(Storage::find($request->storage_id))->name
                : 'Semua Gudang',
        ];

        $pdf = Pdf::loadView('admin.logistic.stock.pdf', [
            'stocks'    => $stocks,
            'filters'   => $filters,
            'printedBy' => $request->user()?->name ?? '-',
            'printedAt' => now(),
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-stok-barang-' . now()->format('Ymd-His') . '.pdf');
    }

    public function show($itemId)
    {
        $batches = BatchStock::with([
            'item',
            'receiptDetail.receipt.storage',
            'receiptDetail.receipt.source',
            'receiptDetail.unit',
            'packageDetail',
        ])
            ->where('item_id', $itemId)
            ->orderByRaw('
                CASE
                    WHEN date_exp IS NULL THEN 1
                    ELSE 0
                END
            ')
            ->orderBy('date_exp', 'asc')
            ->orderBy('date_in', 'asc')
            ->get();

        if ($batches->isEmpty()) {
            abort(404);
        }
        $item = $batches->first()->item;

        return view(
            'admin.logistic.stock.show',
            compact('item', 'batches')
        );
    }
}