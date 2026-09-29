<?php

namespace App\Http\Controllers;

use App\Models\BatchStock;
use App\Models\Storage;
use Illuminate\Http\Request;

class BatchStockController extends Controller
{
    public function index(Request $request)
    {
        $query = BatchStock::query()
            ->with('item')
            ->selectRaw('
                item_id,
                SUM(qty_avb) as total_stock,
                SUM(qty_in) as total_qty_in,
                COUNT(*) as total_batch,
                MIN(date_exp) as nearest_expiry
            ')
            ->groupBy('item_id');
        if ($request->filled('search')) {

            $search = $request->search;

            $query->whereHas('item', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }
        if ($request->filled('storage_id')) {

            $query->whereHas(
                'receiptDetail.receipt',
                function ($q) use ($request) {
                    $q->where('storage_id', $request->storage_id);
                }
            );
        }
        if ($request->filled('status')) {

            switch ($request->status) {

                case 'tersedia':

                    $query->havingRaw('SUM(qty_avb) > 0');

                    break;

                case 'habis':

                    $query->havingRaw('SUM(qty_avb) = 0');

                    break;

                case 'expired':

                    $query->whereNotNull('date_exp')
                        ->whereDate('date_exp', '<', now());

                    break;

                case 'hampir_expired':

                    $query->whereNotNull('date_exp')
                        ->whereDate('date_exp', '>=', now())
                        ->whereDate(
                            'date_exp',
                            '<=',
                            now()->addDays(30)
                        );

                    break;
            }
        }

        $stocks = $query
            ->orderByRaw('
                CASE
                    WHEN nearest_expiry IS NULL THEN 1
                    ELSE 0
                END
            ')
            ->orderBy('nearest_expiry', 'asc')
            ->paginate(10)
            ->withQueryString();
        $storages = Storage::orderBy('name')->get();

        return view(
            'admin.logistic.stock.index',
            compact('stocks', 'storages')
        );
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
