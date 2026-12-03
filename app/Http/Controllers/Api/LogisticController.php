<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Schema;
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
use App\Models\TrcResourceRequest;

class LogisticController extends Controller
{

    public function indexItems()
    {
        $items = Item::query()
            ->with([
                'category:id,name',
                'unit:id,name',
            ])
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'item_code' => $item->item_code,
                    'name' => $item->name,
                    'category_id' => $item->category_id,
                    'category_name' => $item->category?->name,
                    'unit_id' => $item->unit_id,
                    'unit_name' => $item->unit?->name,
                    'is_active' => (bool) $item->is_active,
                ];
            });

        return response()->json([
            'success' => true,
            'message' => 'Data barang berhasil diambil.',
            'data' => $items,
        ]);
    }

    public function detailItem($id)
    {
        $item = Item::with([
            'category:id,name',
            'unit:id,name',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail barang berhasil diambil.',
            'data' => [
                'id' => $item->id,
                'item_code' => $item->item_code,
                'name' => $item->name,
                'category_id' => $item->category_id,
                'category_name' => $item->category?->name,
                'unit_id' => $item->unit_id,
                'unit_name' => $item->unit?->name,
                'is_active' => (bool) $item->is_active,
            ],
        ]);
    }

    public function indexSumber()
    {
        $data = DB::table('sources')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data sumber barang berhasil diambil.',
            'data' => $data,
        ]);
    }

    public function indexGudang()
    {
        $data = DB::table('storages')
            ->select('id', 'name', 'position')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data gudang berhasil diambil.',
            'data' => $data,
        ]);
    }

    public function indexSatuan()
    {
        $data = DB::table('units')
            ->select('id', 'name')
            ->orderBy('name')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data satuan berhasil diambil.',
            'data' => $data,
        ]);
    }

    public function indexLaporanInsiden()
    {
        $columns = Schema::getColumnListing('incident_reports');

        // Ambil hanya kolom yang mungkin diperlukan untuk pilihan dropdown.
        $possibleLabelColumns = [
            'report_number',
            'incident_number',
            'number',
            'title',
            'name',
            'date',
            'incident_date',
            'address',
            'location',
            'status',
        ];

        $selectedColumns = ['id'];

        foreach ($possibleLabelColumns as $column) {
            if (in_array($column, $columns, true)) {
                $selectedColumns[] = $column;
            }
        }

        $reports = DB::table('incident_reports')
            ->select($selectedColumns)
            ->orderByDesc('id')
            ->get()
            ->map(function ($report) {
                $labelFields = [
                    'report_number',
                    'incident_number',
                    'number',
                    'title',
                    'name',
                ];

                $label = null;

                foreach ($labelFields as $field) {
                    if (!empty($report->{$field})) {
                        $label = $report->{$field};
                        break;
                    }
                }

                $report->label = $label ?: 'Laporan Insiden #' . $report->id;

                return $report;
            });

        return response()->json([
            'success' => true,
            'message' => 'Data laporan insiden berhasil diambil.',
            'data' => $reports,
        ]);
    }
    public function indexBarangMasuk()
    {
        abort_unless(
            in_array(Auth::user()->role, [
                'admin_logistik',
                'kepala_logistik',
                'super_admin',
            ], true),
            403,
            'Anda tidak memiliki akses.'
        );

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
        abort_unless(
            in_array(Auth::user()->role, [
                'admin_logistik',
                'kepala_logistik',
                'super_admin',
            ], true),
            403,
            'Anda tidak memiliki akses.'
        );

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
        $userId = $request->user()->id;
        abort_unless(
            in_array(Auth::user()->role, [
                'admin_logistik',
                'super_admin',
            ], true),
            403,
            'Hanya admin logistik yang dapat membuat barang masuk.'
        );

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

        $receipt = DB::transaction(function () use ($validated, $userId) {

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
                'user_id' => $userId,
                'desc' => $validated['desc'] ?? null,
                'status' => 'pending',
                'submitted_at' => now(),
            ]);

            foreach ($validated['items'] as $item) {

                $detail = $receipt->details()->create([
                    'item_id' => $item['item_id'],
                    'qty' => $item['qty'],
                    'unit_id' => $item['unit_id'],
                    'batch_number' => $item['batch_number'],
                    'expired_date' => $item['expired_date'] ?? null,
                ]);

                BatchStock::create([
                    'item_id' => $item['item_id'],
                    'receipt_detail_id' => $detail->id,
                    'package_detail_id' => null,
                    'batch_number' => $item['batch_number'],
                    'date_in' => $validated['date'],
                    'date_exp' => $item['expired_date'] ?? null,
                    'qty_in' => $item['qty'],
                    'qty_avb' => $item['qty'],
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
        abort_unless(
            in_array(Auth::user()->role, [
                'admin_logistik',
                'kepala_logistik',
                'super_admin',
            ], true),
            403,
            'Anda tidak memiliki akses.'
        );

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
        abort_unless(
            in_array(Auth::user()->role, [
                'admin_logistik',
                'kepala_logistik',
                'super_admin',
            ], true),
            403,
            'Anda tidak memiliki akses.'
        );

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
        // Ambil ID user yang sedang login melalui Sanctum
        $userId = $request->user()->id;

        // Validasi hak akses
        abort_unless(
            in_array($request->user()->role, [
                'admin_logistik',
                'super_admin',
            ], true),
            403,
            'Hanya admin logistik yang dapat membuat barang keluar.'
        );

        // Validasi input
        $validated = $request->validate([
            'date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'incident_reports_id' => [
                'required',
                'integer',
                'exists:incident_reports,id',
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
                'integer',
                'exists:items,id',
                'distinct',
            ],
            'items.*.qty' => [
                'required',
                'integer',
                'min:1',
            ],
            'items.*.unit_id' => [
                'nullable',
                'integer',
                'exists:units,id',
            ],
        ]);

        // Semua proses penyimpanan dan pengurangan stok
        // dilakukan dalam satu database transaction.
        $expense = DB::transaction(function () use ($validated, $userId) {

            // Generate nomor pengeluaran otomatis
            do {
                $number = 'EXP-'
                    . str_pad(
                        (string) random_int(0, 999),
                        3,
                        '0',
                        STR_PAD_LEFT
                    )
                    . '-'
                    . str_pad(
                        (string) random_int(0, 999),
                        3,
                        '0',
                        STR_PAD_LEFT
                    );
            } while (
                ExpenseHistory::where('expen_number', $number)->exists()
            );

            $preparedItems = [];

            // Periksa ketersediaan stok semua barang terlebih dahulu
            foreach ($validated['items'] as $index => $item) {

                $batches = BatchStock::where('item_id', $item['item_id'])
                    ->where('qty_avb', '>', 0)
                    ->where(function ($query) use ($validated) {
                        $query->whereNull('date_exp')
                            ->orWhereDate(
                                'date_exp',
                                '>=',
                                $validated['date']
                            );
                    })
                    // FEFO: batch dengan kedaluwarsa terdekat digunakan dahulu
                    ->orderByRaw(
                        'CASE WHEN date_exp IS NULL THEN 1 ELSE 0 END'
                    )
                    ->orderBy('date_exp', 'asc')
                    ->orderBy('date_in', 'asc')
                    ->orderBy('id', 'asc')
                    ->lockForUpdate()
                    ->get();

                $availableQty = $batches->sum('qty_avb');
                $requiredQty = (int) $item['qty'];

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

            // Simpan header pengeluaran
            $expense = ExpenseHistory::create([
                'expen_number' => $number,
                'date' => $validated['date'],
                'incident_reports_id' => $validated['incident_reports_id'],
                'user_id' => $userId,
                'recipient' => $validated['recipient'],
                'desc' => $validated['desc'] ?? null,
            ]);

            // Simpan detail dan distribusi pengurangan stok per batch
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

                $remainingQty = (int) $item['qty'];

                foreach ($batches as $batch) {

                    if ($remainingQty <= 0) {
                        break;
                    }

                    $usedQty = min(
                        $remainingQty,
                        (int) $batch->qty_avb
                    );

                    // Catat batch yang digunakan untuk pengeluaran
                    ExpenseHistoryDetailBatch::create([
                        'expense_detail_id' => $detail->id,
                        'batch_id' => $batch->id,
                        'qty' => $usedQty,
                    ]);

                    // Kurangi stok tersedia pada batch
                    $batch->decrement('qty_avb', $usedQty);

                    $remainingQty -= $usedQty;
                }

                // Pengaman jika stok berubah atau tidak cukup
                if ($remainingQty > 0) {
                    throw ValidationException::withMessages([
                        'items' => [
                            'Stok tidak mencukupi saat proses pengeluaran.',
                        ],
                    ]);
                }
            }

            return $expense;
        });

        // Ambil relasi untuk response API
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
    public function indexTrcResourceRequests(Request $request)
    {
        abort_unless(
            in_array(Auth::user()->role, [
                'admin_logistik',
                'kepala_logistik',
                'super_admin',
            ], true),
            403,
            'Anda tidak memiliki akses.'
        );
        $requests = TrcResourceRequest::with([
            'requestedBy:id,name,role',
            'assignment',
            'assignment.incidentReport',
        ])
            ->latest()
            ->paginate(15);

        return response()->json([
            'success' => true,
            'message' => 'Data permintaan logistik TRC berhasil diambil.',
            'data' => $requests,
        ]);
    }
    public function reviewTrcResourceRequest(Request $request, $id)
    {
        abort_unless(
            Auth::user()->role === 'kepala_logistik',
            403,
            'Hanya Kepala Logistik yang dapat menyetujui atau menolak permintaan.'
        );

        $validated = $request->validate([
            'decision' => 'required|in:approved,rejected',
            'review_note' => 'nullable|string|max:2000',
        ]);

        $resourceRequest = DB::transaction(function () use ($validated, $id) {
            $resourceRequest = TrcResourceRequest::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($resourceRequest->status !== 'submitted') {
                abort(422, 'Permintaan ini sudah diproses atau tidak dapat ditinjau.');
            }

            if ($validated['decision'] === 'approved') {
                $resourceRequest->approved_quantity = $resourceRequest->quantity;
            }
            $resourceRequest->status = $validated['decision'];
            $resourceRequest->reviewed_by = Auth::id();
            $resourceRequest->reviewed_at = now();
            $resourceRequest->review_note = $validated['review_note'] ?? null;

            $logs = $resourceRequest->status_logs ?? [];

            $logs[] = [
                'status' => $validated['decision'],
                'note' => $validated['review_note'] ?? null,
                'changed_by' => Auth::id(),
                'changed_at' => now()->toDateTimeString(),
            ];

            $resourceRequest->status_logs = $logs;
            $resourceRequest->save();

            return $resourceRequest->load([
                'requestedBy:id,name,role',
                'reviewedBy:id,name,role',
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => $validated['decision'] === 'approved'
                ? 'Permintaan logistik TRC disetujui.'
                : 'Permintaan logistik TRC ditolak.',
            'data' => $resourceRequest,
        ]);
    }
    
    public function prepareTrcResourceRequest(Request $request, $id)
    {
        abort_unless(
            in_array($request->user()->role, [
                'admin_logistik',
                'super_admin',
            ], true),
            403,
            'Hanya Admin Logistik yang dapat menyiapkan barang.'
        );

        $validated = $request->validate([
            'prepared_quantity' => 'required|integer|min:1',
        ]);

        $resourceRequest = DB::transaction(function () use ($validated, $id) {
            $resourceRequest = TrcResourceRequest::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pengajuan baru langsung dapat disiapkan.
            // Status approved tetap didukung untuk data lama.
            if (!in_array($resourceRequest->status, [
                'submitted',
                'approved',
            ], true)) {
                abort(422, 'Permintaan tidak dapat disiapkan karena statusnya tidak sesuai.');
            }

            $maximumQuantity = $resourceRequest->status === 'submitted'
                ? (float) $resourceRequest->quantity
                : (float) $resourceRequest->approved_quantity;

            if ($validated['prepared_quantity'] > $maximumQuantity) {
                throw ValidationException::withMessages([
                    'prepared_quantity' => [
                        'Jumlah yang disiapkan tidak boleh melebihi jumlah permintaan.',
                    ],
                ]);
            }

            // Untuk pengajuan baru, jumlah permintaan menjadi batas persiapan.
            if ($resourceRequest->status === 'submitted') {
                $resourceRequest->approved_quantity = $resourceRequest->quantity;
            }

            $resourceRequest->prepared_quantity = $validated['prepared_quantity'];
            $resourceRequest->status = 'prepared';

            $logs = $resourceRequest->status_logs ?? [];

            $logs[] = [
                'status' => 'prepared',
                'note' => 'Barang telah disiapkan oleh Admin Logistik.',
                'changed_by' => Auth::id(),
                'changed_at' => now()->toDateTimeString(),
            ];

            $resourceRequest->status_logs = $logs;
            $resourceRequest->save();

            return $resourceRequest;
        });

        return response()->json([
            'success' => true,
            'message' => 'Jumlah barang yang disiapkan berhasil dicatat.',
            'data' => $resourceRequest,
        ]);
    }

    public function distributeTrcResourceRequest(Request $request, $id)
    {
        abort_unless(
            in_array($request->user()->role, [
                'admin_logistik',
                'super_admin',
            ], true),
            403,
            'Hanya Admin Logistik yang dapat mendistribusikan barang.'
        );

        $validated = $request->validate([
            'item_id' => [
                'required',
                'integer',
                'exists:items,id',
            ],
            'unit_id' => [
                'nullable',
                'integer',
                'exists:units,id',
            ],
            'date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
        ]);

        $expense = DB::transaction(function () use ($validated, $id) {
            $resourceRequest = TrcResourceRequest::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($resourceRequest->status !== 'prepared') {
                abort(422, 'Permintaan harus berstatus disiapkan sebelum didistribusikan.');
            }

            $quantity = (float) $resourceRequest->prepared_quantity;

            if ($quantity <= 0 || floor($quantity) != $quantity) {
                throw ValidationException::withMessages([
                    'prepared_quantity' => [
                        'Jumlah distribusi harus berupa bilangan bulat karena stok saat ini menggunakan satuan bilangan bulat.',
                    ],
                ]);
            }

            $quantity = (int) $quantity;

            $resourceRequest->loadMissing([
                'assignment.incidentReport',
                'requestedBy',
            ]);

            $incidentReportId = $resourceRequest->assignment
                ?->incidentReport
                ?->id;

            if (!$incidentReportId) {
                throw ValidationException::withMessages([
                    'assignment' => [
                        'Laporan insiden dari penugasan TRC tidak ditemukan.',
                    ],
                ]);
            }


            $item = Item::with('unit')
                ->where('is_active', true)
                ->whereKey($validated['item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            // Cocokkan nama barang dengan permintaan TRC.
            $requestedItemName = mb_strtolower(trim($resourceRequest->item_name));
            $masterItemName = mb_strtolower(trim($item->name));

            if ($requestedItemName !== $masterItemName) {
                throw ValidationException::withMessages([
                    'item_id' => [
                        'Barang yang dipilih tidak sesuai dengan nama barang yang diminta TRC. '
                            . 'Barang yang diminta: ' . $resourceRequest->item_name,
                    ],
                ]);
            }

            // Pastikan barang master mempunyai satuan.
            if (!$item->unit) {
                throw ValidationException::withMessages([
                    'unit_id' => [
                        'Satuan barang master belum tersedia. Lengkapi satuan barang terlebih dahulu.',
                    ],
                ]);
            }

            // Cocokkan satuan permintaan TRC dengan satuan barang master.
            $requestedUnit = mb_strtolower(trim($resourceRequest->unit));
            $masterUnit = mb_strtolower(trim($item->unit->name));

            if ($requestedUnit !== $masterUnit) {
                throw ValidationException::withMessages([
                    'unit_id' => [
                        'Satuan barang tidak sesuai dengan permintaan TRC. '
                            . 'Satuan yang diminta: ' . $resourceRequest->unit
                            . ', satuan barang master: ' . $item->unit->name,
                    ],
                ]);
            }

            // Pastikan satuan yang dikirim Admin sesuai dengan satuan master.
            $unitId = $validated['unit_id'] ?? $item->unit_id;

            if ((int) $unitId !== (int) $item->unit_id) {
                throw ValidationException::withMessages([
                    'unit_id' => [
                        'Satuan yang dipilih tidak sesuai dengan satuan master barang.',
                    ],
                ]);
            }

            $batches = BatchStock::where('item_id', $item->id)
                ->where('qty_avb', '>', 0)
                ->where(function ($query) use ($validated) {
                    $query->whereNull('date_exp')
                        ->orWhereDate('date_exp', '>=', $validated['date']);
                })
                ->orderByRaw(
                    'CASE WHEN date_exp IS NULL THEN 1 ELSE 0 END'
                )
                ->orderBy('date_exp', 'asc')
                ->orderBy('date_in', 'asc')
                ->orderBy('id', 'asc')
                ->lockForUpdate()
                ->get();

            $availableQty = $batches->sum('qty_avb');

            if ($availableQty < $quantity) {
                throw ValidationException::withMessages([
                    'item_id' => [
                        "Stok {$item->name} tidak mencukupi. Stok tersedia: {$availableQty}, jumlah disiapkan: {$quantity}.",
                    ],
                ]);
            }

            do {
                $number = 'EXP-'
                    . str_pad(
                        (string) random_int(0, 999),
                        3,
                        '0',
                        STR_PAD_LEFT
                    )
                    . '-'
                    . str_pad(
                        (string) random_int(0, 999),
                        3,
                        '0',
                        STR_PAD_LEFT
                    );
            } while (
                ExpenseHistory::where('expen_number', $number)->exists()
            );

            $recipient = $resourceRequest->requestedBy?->name
                ?? 'Tim TRC';

            $expense = ExpenseHistory::create([
                'expen_number' => $number,
                'date' => $validated['date'],
                'incident_reports_id' => $incidentReportId,
                'user_id' => Auth::id(),
                'recipient' => $recipient,
                'desc' => 'Distribusi permintaan TRC '
                    . $resourceRequest->request_number
                    . ' (ID permintaan: '
                    . $resourceRequest->id
                    . ')',
            ]);

            $detail = ExpenseHistoryDetail::create([
                'expense_id' => $expense->id,
                'item_id' => $item->id,
                'package_id' => null,
                'qty' => $quantity,
                'unit_id' => $unitId,
            ]);

            $remainingQty = $quantity;

            foreach ($batches as $batch) {
                if ($remainingQty <= 0) {
                    break;
                }

                $usedQty = min(
                    $remainingQty,
                    (int) $batch->qty_avb
                );

                ExpenseHistoryDetailBatch::create([
                    'expense_detail_id' => $detail->id,
                    'batch_id' => $batch->id,
                    'qty' => $usedQty,
                ]);

                $batch->decrement('qty_avb', $usedQty);

                $remainingQty -= $usedQty;
            }

            if ($remainingQty > 0) {
                throw ValidationException::withMessages([
                    'item_id' => [
                        'Stok tidak mencukupi saat proses distribusi.',
                    ],
                ]);
            }

            $resourceRequest->status = 'distributed';
            $resourceRequest->distributed_at = now();

            $logs = $resourceRequest->status_logs ?? [];
            $logs[] = [
                'status' => 'distributed',
                'note' => 'Barang didistribusikan. Nomor pengeluaran: '
                    . $number,
                'changed_by' => Auth::id(),
                'changed_at' => now()->toDateTimeString(),
                'expense_id' => $expense->id,
            ];

            $resourceRequest->status_logs = $logs;
            $resourceRequest->save();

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
            'message' => 'Barang berhasil didistribusikan dan stok telah diperbarui.',
            'data' => $expense,
        ], 201);
    }
    
    public function searchAvailableTrcItems(Request $request)
    {
        $validated = $request->validate([
            'category' => 'required|in:Logistik,Peralatan',
            'q' => 'nullable|string|max:255',
        ]);

        $category = $validated['category'];
        $search = trim($validated['q'] ?? '');

        // Hitung stok dari batch yang masih berlaku.
        $availableStocks = DB::table('batch_stocks')
            ->select(
                'item_id',
                DB::raw('SUM(qty_avb) as available_qty')
            )
            ->where('qty_avb', '>', 0)
            ->where(function ($query) {
                $query->whereNull('date_exp')
                    ->orWhereDate('date_exp', '>=', now()->toDateString());
            })
            ->groupBy('item_id');

        $items = DB::table('items')
            ->joinSub($availableStocks, 'available_stocks', function ($join) {
                $join->on('items.id', '=', 'available_stocks.item_id');
            })
            ->join('category_items', 'items.category_id', '=', 'category_items.id')
            ->leftJoin('units', 'items.unit_id', '=', 'units.id')
            ->where('items.is_active', true)
            ->where('category_items.trc_category', $category)
            ->where('available_stocks.available_qty', '>', 0)
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('items.name', 'like', '%' . $search . '%')
                        ->orWhere('items.item_code', 'like', '%' . $search . '%');
                });
            })
            ->select(
                'items.id',
                'items.item_code',
                'items.name',
                'category_items.name as category',
                'category_items.trc_category',
                'units.name as unit',
                'available_stocks.available_qty'
            )
            ->orderBy('items.name')
            ->limit(10)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar barang tersedia berhasil diambil.',
            'data' => $items,
        ]);
    }

}
