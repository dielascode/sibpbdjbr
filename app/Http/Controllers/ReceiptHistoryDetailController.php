<?php

namespace App\Http\Controllers;

use App\Models\ReceiptHistory;
use App\Models\ReceiptHistoryDetail;
use App\Models\BatchStock;
use App\Models\Item;
use App\Models\Unit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ReceiptHistoryDetailController extends Controller
{
    public function create($receipt)
    {
        $receipt = ReceiptHistory::findOrFail($receipt);

        $items = Item::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view(
            'admin.logistic.receipt.details.create',
            compact('receipt', 'items', 'units')
        );
    }

    public function store(Request $request, $receipt)
    {
        $receipt = ReceiptHistory::findOrFail($receipt);

        $validated = $request->validate([
            'item_id' => [
                'required',
                'exists:items,id',
            ],

            'qty' => [
                'required',
                'integer',
                'min:1',
            ],

            'unit_id' => [
                'required',
                'exists:units,id',
            ],

            'batch_number' => [
                'required',
                'string',
                'max:50',
                'unique:batch_stocks,batch_number',
            ],

            'date_exp' => [
                'nullable',
                'date',
                'after_or_equal:' . $receipt->date,
            ],
        ], [
            'item_id.required' => 'Barang wajib dipilih.',
            'item_id.exists' => 'Barang tidak ditemukan.',

            'qty.required' => 'Jumlah barang wajib diisi.',
            'qty.integer' => 'Jumlah harus berupa angka.',
            'qty.min' => 'Jumlah minimal 1.',

            'unit_id.required' => 'Satuan wajib dipilih.',
            'unit_id.exists' => 'Satuan tidak ditemukan.',

            'batch_number.required' => 'Nomor batch wajib diisi.',
            'batch_number.string' => 'Nomor batch harus berupa teks.',
            'batch_number.max' => 'Nomor batch maksimal 50 karakter.',
            'batch_number.unique' => 'Nomor batch tersebut sudah digunakan.',

            'date_exp.date' => 'Tanggal kedaluwarsa tidak valid.',
            'date_exp.after_or_equal' => 'Tanggal kedaluwarsa tidak boleh sebelum tanggal penerimaan.',
        ]);

        DB::transaction(function () use ($validated, $receipt) {

            $detail = ReceiptHistoryDetail::create([
                'receipt_id' => $receipt->id,
                'item_id' => $validated['item_id'],
                'qty' => $validated['qty'],
                'unit_id' => $validated['unit_id'],
            ]);

            // 2. Buat stok batch
            BatchStock::create([
                'item_id' => $validated['item_id'],
                'receipt_detail_id' => $detail->id,
                'package_detail_id' => null,
                'batch_number' => $validated['batch_number'],
                'date_in' => $receipt->date,
                'date_exp' => $validated['date_exp'] ?? null,
                'qty_in' => $validated['qty'],
                'qty_avb' => $validated['qty'],
            ]);
        });

        return redirect()
            ->route('receipts.show', $receipt->id)
            ->with('success', 'Barang berhasil ditambahkan ke penerimaan dan stok batch berhasil dibuat.');
    }
}
