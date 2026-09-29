<?php

namespace App\Http\Controllers;

use App\Models\BatchStock;
use App\Models\ExpenseHistory;
use App\Models\ExpenseHistoryDetail;
use App\Models\ExpenseHistoryDetailBatch;
use App\Models\Item;
use App\Models\Package;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExpenseHistoryDetailController extends Controller
{
    public function show($expenseId)
    {
        $expense = ExpenseHistory::with([
            'incidentReport',
            'user',
            'details.item',
            'details.package',
            'details.unit',
            'details.batches.batch',
        ])->findOrFail($expenseId);

        return view(
            'admin.logistic.expense.show',
            compact('expense')
        );
    }

    public function create($expenseId)
    {
        $expense = ExpenseHistory::findOrFail($expenseId);

        $items = Item::orderBy('name')->get();

        $packages = Package::orderBy('name')->get();

        $units = Unit::orderBy('name')->get();

        return view(
            'admin.logistic.expense.detail.create',
            compact(
                'expense',
                'items',
                'packages',
                'units'
            )
        );
    }
    public function store(Request $request, $expenseId)
    {
        $expense = ExpenseHistory::findOrFail($expenseId);

        $validated = $request->validate([
            'item_id' => ['nullable', 'exists:items,id'],
            'package_id' => ['nullable', 'exists:packages,id'],
            'qty' => ['required', 'integer', 'min:1'],
            'unit_id' => ['nullable', 'exists:units,id'],
        ]);

        // Harus pilih barang atau paket
        if (empty($validated['item_id']) && empty($validated['package_id'])) {
            return back()
                ->withErrors([
                    'item_id' => 'Pilih barang atau paket yang akan dikeluarkan.',
                ])
                ->withInput();
        }

        /*
    |--------------------------------------------------------------------------
    | PENGELUARAN BARANG
    |--------------------------------------------------------------------------
    */

        if (!empty($validated['item_id'])) {

            $requiredQty = $validated['qty'];

            // Ambil batch yang masih tersedia
            $batches = BatchStock::where(
                'item_id',
                $validated['item_id']
            )
                ->where('qty_avb', '>', 0)
                ->where(function ($query) {
                    $query->whereNull('date_exp')
                        ->orWhereDate('date_exp', '>=', now());
                })
                ->orderByRaw(
                    'CASE WHEN date_exp IS NULL THEN 1 ELSE 0 END'
                )
                ->orderBy('date_exp', 'asc')
                ->orderBy('date_in', 'asc')
                ->get();

            // Hitung total stok
            $availableQty = $batches->sum('qty_avb');

            // CEK STOK SEBELUM TRANSACTION
            if ($availableQty < $requiredQty) {
                return back()
                    ->withInput()
                    ->with(
                        'error',
                        "Stok barang tidak mencukupi. Stok tersedia: {$availableQty}, sedangkan yang diminta: {$requiredQty}."
                    );
            }

            /*
        |--------------------------------------------------------------------------
        | SIMPAN PENGELUARAN
        |--------------------------------------------------------------------------
        */

            DB::transaction(function () use (
                $validated,
                $expense,
                $batches,
                $requiredQty
            ) {

                $detail = ExpenseHistoryDetail::create([
                    'expense_id' => $expense->id,
                    'item_id' => $validated['item_id'],
                    'package_id' => null,
                    'qty' => $requiredQty,
                    'unit_id' => $validated['unit_id'] ?? null,
                ]);

                $remainingQty = $requiredQty;

                foreach ($batches as $batch) {

                    if ($remainingQty <= 0) {
                        break;
                    }

                    $usedQty = min(
                        $remainingQty,
                        $batch->qty_avb
                    );

                    // Simpan batch yang digunakan
                    ExpenseHistoryDetailBatch::create([
                        'expense_detail_id' => $detail->id,
                        'batch_id' => $batch->id,
                        'qty' => $usedQty,
                    ]);

                    // Kurangi stok
                    $batch->decrement(
                        'qty_avb',
                        $usedQty
                    );

                    $remainingQty -= $usedQty;
                }
            });
        }

        /*
    |--------------------------------------------------------------------------
    | PENGELUARAN PAKET
    |--------------------------------------------------------------------------
    */

        if (!empty($validated['package_id'])) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Pengeluaran paket belum diaktifkan.'
                );
        }

        return redirect()
            ->route('expenses.show', $expense->id)
            ->with(
                'success',
                'Barang berhasil ditambahkan ke pengeluaran.'
            );
    }
}
