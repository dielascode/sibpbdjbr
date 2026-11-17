<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BatchStock;
use App\Models\ReceiptHistory;
use App\Models\ReceiptHistoryDetail;
use Illuminate\Http\Request;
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

    public function indexBarangKeluar() {}

    public function detailBarangKeluar($id) {}

    public function storeBarangKeluar(Request $request) {}


    public function indexStok() {}

    public function detailStok($id) {}
}
