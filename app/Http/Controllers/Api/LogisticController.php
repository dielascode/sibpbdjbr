<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BatchStock;
use App\Models\ReceiptHistory;
use App\Models\ReceiptHistoryDetail;
use App\Models\ExpenseHistory;
use App\Models\ExpenseHistoryDetail;
use App\Models\ExpenseHistoryDetailBatch;
use Illuminate\Http\Request;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LogisticController extends Controller
{
    public function indexBarangMasuk()
    {
        // abort_unless(
        //     in_array(Auth::user()->role, [
        //         'admin_logistik',
        //         'kepala_logistik',
        //         'super_admin',
        //     ], true),
        //     403,
        //     'Anda tidak memiliki akses.'
        // );

        $data = ReceiptHistory::with([
            'source:id,name',
            'storage:id,name',
            'user:id,name',
            'details',
        ])
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar barang masuk berhasil diambil.',
            'data' => $data,
        ]);
    }

    public function detailBarangMasuk($id)
    {
        // abort_unless(
        //     in_array(Auth::user()->role, [
        //         'admin_logistik',
        //         'kepala_logistik',
        //         'super_admin',
        //     ], true),
        //     403,
        //     'Anda tidak memiliki akses.'
        // );

        $receipt = ReceiptHistory::with([
            'source:id,name',
            'storage:id,name',
            'user:id,name',
            'reviewer:id,name',
            'details',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail barang masuk berhasil diambil.',
            'data' => $receipt,
        ]);
    }

    public function storeBarangMasuk(Request $request)
    {
        // abort_unless(
        //     in_array(Auth::user()->role, [
        //         'admin_logistik',
        //         'super_admin',
        //     ], true),
        //     403,
        //     'Hanya admin logistik yang dapat membuat barang masuk.'
        // );

        $validated = $request->validate([
            'date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'source_id' => [
                'required',
                'exists:sources,id',
            ],
            'storage_id' => [
                'required',
                'exists:storages,id',
            ],
            'desc' => [
                'nullable',
                'string',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*.item_id' => [
                'required',
                'exists:items,id',
            ],
            'items.*.qty' => [
                'required',
                'integer',
                'min:1',
            ],
            'items.*.unit_id' => [
                'required',
                'exists:units,id',
            ],
            'items.*.batch_number' => [
                'required',
                'string',
                'max:50',
                'distinct',
            ],
            'items.*.expired_date' => [
                'nullable',
                'date',
                'after_or_equal:date',
            ],
        ], [
            'date.required' => 'Tanggal penerimaan wajib diisi.',
            'date.before_or_equal' => 'Tanggal penerimaan tidak boleh melebihi hari ini.',
            'source_id.required' => 'Sumber penerimaan wajib dipilih.',
            'source_id.exists' => 'Sumber penerimaan tidak ditemukan.',
            'storage_id.required' => 'Gudang penyimpanan wajib dipilih.',
            'storage_id.exists' => 'Gudang penyimpanan tidak ditemukan.',
            'items.required' => 'Minimal harus ada satu barang.',
            'items.min' => 'Minimal harus ada satu barang.',
            'items.*.item_id.required' => 'Barang wajib dipilih.',
            'items.*.item_id.exists' => 'Barang tidak ditemukan.',
            'items.*.qty.required' => 'Jumlah barang wajib diisi.',
            'items.*.qty.min' => 'Jumlah barang minimal 1.',
            'items.*.unit_id.required' => 'Satuan barang wajib dipilih.',
            'items.*.unit_id.exists' => 'Satuan barang tidak ditemukan.',
            'items.*.batch_number.required' => 'Nomor batch wajib diisi.',
            'items.*.batch_number.distinct' => 'Nomor batch tidak boleh sama dalam satu transaksi.',
            'items.*.expired_date.after_or_equal' => 'Tanggal kedaluwarsa tidak boleh sebelum tanggal penerimaan.',
        ]);

        $batchNumbers = collect($validated['items'])
            ->pluck('batch_number')
            ->all();

        $batchExists = BatchStock::whereIn('batch_number', $batchNumbers)
            ->exists();

        $receiptDetailExists = ReceiptHistoryDetail::whereIn(
            'batch_number',
            $batchNumbers
        )->exists();

        if ($batchExists || $receiptDetailExists) {
            throw ValidationException::withMessages([
                'items' => [
                    'Salah satu nomor batch sudah pernah digunakan.',
                ],
            ]);
        }

        $receipt = DB::transaction(function () use ($validated) {

            do {
                $digits = str_pad(
                    (string) random_int(0, 999999),
                    6,
                    '0',
                    STR_PAD_LEFT
                );

                $recNumber = 'RC-'
                    . substr($digits, 0, 3)
                    . '-'
                    . substr($digits, 3, 3);
            } while (
                ReceiptHistory::where('rec_number', $recNumber)->exists()
            );

            $receipt = ReceiptHistory::create([
                'rec_number' => $recNumber,
                'date' => $validated['date'],
                'source_id' => $validated['source_id'],
                'storage_id' => $validated['storage_id'],
                'user_id' => 4, //nanti digaanti sama id user yang login
                'desc' => $validated['desc'] ?? null,

                'status' => 'pending',
                'submitted_at' => now(),
            ]);

            foreach ($validated['items'] as $item) {
                $receipt->details()->create([
                    'item_id' => $item['item_id'],
                    'qty' => $item['qty'],
                    'unit_id' => $item['unit_id'],
                    'batch_number' => $item['batch_number'],
                    'expired_date' => $item['expired_date'] ?? null,
                ]);
            }

            return $receipt;
        });

        $receipt->load([
            'source:id,name',
            'storage:id,name',
            'user:id,name',
            'details',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Barang masuk berhasil disimpan dan diajukan untuk validasi.',
            'data' => $receipt,
        ], 201);
    }

    public function indexBarangKeluar()
    {
        // abort_unless(
        //     in_array(Auth::user()->role, [
        //         'admin_logistik',
        //         'kepala_logistik',
        //         'super_admin',
        //     ], true),
        //     403,
        //     'Anda tidak memiliki akses.'
        // );

        $data = ExpenseHistory::with([
            'incidentReport',
            'user',
            'details.item',
            'details.unit',
            'details.batches.batch',
        ])
            ->latest('date')
            ->latest('id')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Daftar barang keluar berhasil diambil.',
            'data' => $data,
        ]);
    }

    public function detailBarangKeluar($id)
    {
        // abort_unless(
        //     in_array(Auth::user()->role, [
        //         'admin_logistik',
        //         'kepala_logistik',
        //         'super_admin',
        //     ], true),
        //     403,
        //     'Anda tidak memiliki akses.'
        // );

        $expense = ExpenseHistory::with([
            'incidentReport',
            'user',
            'details.item',
            'details.package',
            'details.unit',
            'details.batches.batch.item',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail barang keluar berhasil diambil.',
            'data' => $expense,
        ]);
    }
    public function storeBarangKeluar(Request $request)
    {
        // abort_unless(
        //     in_array(Auth::user()->role, [
        //         'admin_logistik',
        //         'super_admin',
        //     ], true),
        //     403,
        //     'Hanya admin logistik yang dapat membuat barang keluar.'
        // );

        $validated = $request->validate([
            'date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'incident_reports_id' => [
                'required',
                // 'exists:incident_reports,id', mati sementara
            ],
            'recipient' => [
                'required',
                'string',
                'max:150',
            ],
            'desc' => [
                'nullable',
                'string',
            ],
            'items' => [
                'required',
                'array',
                'min:1',
            ],
            'items.*.item_id' => [
                'required',
                'exists:items,id',
            ],
            'items.*.qty' => [
                'required',
                'integer',
                'min:1',
            ],
            'items.*.unit_id' => [
                'nullable',
                'exists:units,id',
            ],
        ]);

        $expense = DB::transaction(function () use ($validated) {

            do {
                $number = 'EXP-'
                    . str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT)
                    . '-'
                    . str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
            } while (
                ExpenseHistory::where('expen_number', $number)->exists()
            );

            $preparedItems = [];

            foreach ($validated['items'] as $index => $item) {

                $batches = BatchStock::where('item_id', $item['item_id'])
                    ->where('qty_avb', '>', 0)
                    ->where(function ($query) use ($validated) {
                        $query->whereNull('date_exp')
                            ->orWhereDate('date_exp', '>=', $validated['date']);
                    })
                    ->orderByRaw('CASE WHEN date_exp IS NULL THEN 1 ELSE 0 END')
                    ->orderBy('date_exp', 'asc')
                    ->orderBy('date_in', 'asc')
                    ->orderBy('id', 'asc')
                    ->lockForUpdate()
                    ->get();

                $availableQty = $batches->sum('qty_avb');
                $requiredQty = $item['qty'];

                if ($availableQty < $requiredQty) {
                    throw ValidationException::withMessages([
                        "items.{$index}.qty" => [
                            "Stok barang ID {$item['item_id']} tidak mencukupi. "
                                . "Stok tersedia: {$availableQty}, "
                                . "jumlah diminta: {$requiredQty}.",
                        ],
                    ]);
                }

                $preparedItems[] = [
                    'data' => $item,
                    'batches' => $batches,
                ];
            }

            $expense = ExpenseHistory::create([
                'expen_number' => $number,
                'date' => $validated['date'],
                // 'incident_reports_id' => $validated['incident_reports_id'],
                'incident_reports_id' => 1, //sementara
                // 'user_id' => auth()->id(),
                'user_id' => 4, //sementara
                'recipient' => $validated['recipient'],
                'desc' => $validated['desc'] ?? null,
            ]);

            foreach ($preparedItems as $prepared) {

                $item = $prepared['data'];
                $batches = $prepared['batches'];

                $detail = ExpenseHistoryDetail::create([
                    'expense_id' => $expense->id,
                    'item_id' => $item['item_id'],
                    'package_id' => null,
                    'qty' => $item['qty'],
                    'unit_id' => $item['unit_id'] ?? null,
                ]);

                $remainingQty = $item['qty'];

                foreach ($batches as $batch) {

                    if ($remainingQty <= 0) {
                        break;
                    }

                    $usedQty = min(
                        $remainingQty,
                        $batch->qty_avb
                    );

                    ExpenseHistoryDetailBatch::create([
                        'expense_detail_id' => $detail->id,
                        'batch_id' => $batch->id,
                        'qty' => $usedQty,
                    ]);

                    $batch->decrement('qty_avb', $usedQty);

                    $remainingQty -= $usedQty;
                }
            }

            return $expense;
        });

        $expense->load([
            'incidentReport',
            'user',
            'details.item',
            'details.unit',
            'details.batches.batch',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Barang keluar berhasil disimpan dan stok berhasil diperbarui.',
            'data' => $expense,
        ], 201);
    }


    public function indexStok()
    {
        // abort_unless(
        //     in_array(Auth::user()->role, [
        //         'admin_logistik',
        //         'kepala_logistik',
        //         'super_admin',
        //     ], true),
        //     403,
        //     'Anda tidak memiliki akses.'
        // );

        $data = Item::query()
            ->leftJoin('category_items', 'items.category_id', '=', 'category_items.id')
            ->leftJoin('units', 'items.unit_id', '=', 'units.id')
            ->leftJoin('batch_stocks', 'items.id', '=', 'batch_stocks.item_id')
            ->select(
                'items.id',
                'items.item_code',
                'items.name',
                'items.is_active',
                'category_items.name as category_name',
                'units.name as unit_name',
                DB::raw('COALESCE(SUM(batch_stocks.qty_in), 0) as total_qty_in'),
                DB::raw('COALESCE(SUM(batch_stocks.qty_avb), 0) as total_qty_available'),
                DB::raw('COUNT(batch_stocks.id) as total_batches')
            )
            ->where('items.is_active', true)
            ->groupBy(
                'items.id',
                'items.item_code',
                'items.name',
                'items.is_active',
                'category_items.name',
                'units.name'
            )
            ->orderBy('items.name')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Data stok berhasil diambil.',
            'data' => $data,
        ]);
    }

    public function detailStok($id)
    {
        // abort_unless(
        //     in_array(Auth::user()->role, [
        //         'admin_logistik',
        //         'kepala_logistik',
        //         'super_admin',
        //     ], true),
        //     403,
        //     'Anda tidak memiliki akses.'
        // );

        $item = Item::with([
            'category',
            'unit',
        ])->findOrFail($id);

        $batches = BatchStock::with([
            'receiptDetail.receipt.storage',
            'packageDetail',
        ])
            ->where('item_id', $item->id)
            ->orderByRaw('CASE WHEN date_exp IS NULL THEN 1 ELSE 0 END')
            ->orderBy('date_exp', 'asc')
            ->orderBy('date_in', 'asc')
            ->paginate(10);

        return response()->json([
            'success' => true,
            'message' => 'Detail stok berhasil diambil.',
            'data' => [
                'item' => [
                    'id' => $item->id,
                    'item_code' => $item->item_code,
                    'name' => $item->name,
                    'category' => $item->category?->name,
                    'unit' => $item->unit?->name,
                ],
                'total_qty_in' => BatchStock::where('item_id', $item->id)
                    ->sum('qty_in'),
                'total_qty_available' => BatchStock::where('item_id', $item->id)
                    ->sum('qty_avb'),
                'batches' => $batches,
            ],
        ]);
    }
}
