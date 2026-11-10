<?php

namespace App\Http\Controllers;

use App\Models\BatchStock;
use App\Models\Item;
use App\Models\ReceiptHistory;
use App\Models\ReceiptHistoryDetail;
use App\Models\Unit;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ReceiptHistoryDetailController extends Controller
{
    public function create($receipt)
    {
        $receipt = ReceiptHistory::findOrFail($receipt);
        $this->ensureReceiptEditable($receipt);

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
        $this->ensureReceiptEditable($receipt);

        $uniqueBatchNumber = Rule::unique('batch_stocks', 'batch_number');
        $uniqueDetailBatchNumber = Rule::unique('receipt_history_details', 'batch_number');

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
                $uniqueBatchNumber,
                $uniqueDetailBatchNumber,
            ],

            'date_exp' => [
                'nullable',
                'date',
                'after_or_equal:'.$receipt->date,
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

        DB::transaction(function () use ($validated, $receipt): void {
            $lockedReceipt = ReceiptHistory::query()
                ->whereKey($receipt->id)
                ->lockForUpdate()
                ->firstOrFail();
            $this->ensureReceiptEditable($lockedReceipt);

            ReceiptHistoryDetail::create([
                'receipt_id' => $receipt->id,
                'item_id' => $validated['item_id'],
                'qty' => $validated['qty'],
                'unit_id' => $validated['unit_id'],
                'batch_number' => $validated['batch_number'],
                'expired_date' => $validated['date_exp'] ?? null,
            ]);
        });

        return redirect()
            ->route('receipts.show', $receipt->id)
            ->with('success', 'Barang berhasil ditambahkan. Stok akan dicatat setelah penerimaan disetujui.');
    }

    public function edit(int $receiptId, int $detailId): View
    {
        $receipt = ReceiptHistory::findOrFail($receiptId);
        $this->ensureReceiptEditable($receipt);
        $detail = $receipt->details()
            ->with(['item', 'unit', 'batchStock'])
            ->findOrFail($detailId);
        $items = Item::orderBy('name')->get();
        $units = Unit::orderBy('name')->get();

        return view(
            'admin.logistic.receipt.details.edit',
            compact('receipt', 'detail', 'items', 'units')
        );
    }

    public function update(Request $request, int $receiptId, int $detailId): RedirectResponse
    {
        $receipt = ReceiptHistory::findOrFail($receiptId);
        $this->ensureReceiptEditable($receipt);
        $detail = $receipt->details()
            ->with('batchStock')
            ->findOrFail($detailId);
        $uniqueBatchNumber = Rule::unique('batch_stocks', 'batch_number');
        $uniqueDetailBatchNumber = Rule::unique('receipt_history_details', 'batch_number')
            ->ignore($detail->id);

        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'qty' => ['required', 'integer', 'min:1'],
            'unit_id' => ['required', 'exists:units,id'],
            'batch_number' => [
                'required',
                'string',
                'max:50',
                $uniqueBatchNumber,
                $uniqueDetailBatchNumber,
            ],
            'date_exp' => [
                'nullable',
                'date',
                'after_or_equal:'.$receipt->date->format('Y-m-d'),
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
            'batch_number.max' => 'Nomor batch maksimal 50 karakter.',
            'batch_number.unique' => 'Nomor batch tersebut sudah digunakan.',
            'date_exp.date' => 'Tanggal kedaluwarsa tidak valid.',
            'date_exp.after_or_equal' => 'Tanggal kedaluwarsa tidak boleh sebelum tanggal penerimaan.',
        ]);

        DB::transaction(function () use ($receiptId, $detailId, $validated): void {
            $receipt = ReceiptHistory::query()
                ->whereKey($receiptId)
                ->lockForUpdate()
                ->firstOrFail();
            $this->ensureReceiptEditable($receipt);
            $detail = $receipt->details()
                ->lockForUpdate()
                ->findOrFail($detailId);

            if (! empty($validated['date_exp']) && $validated['date_exp'] < $receipt->date->format('Y-m-d')) {
                throw ValidationException::withMessages([
                    'date_exp' => 'Tanggal kedaluwarsa tidak boleh sebelum tanggal penerimaan.',
                ]);
            }

            $detail->update([
                'item_id' => $validated['item_id'],
                'qty' => $validated['qty'],
                'unit_id' => $validated['unit_id'],
                'batch_number' => $validated['batch_number'],
                'expired_date' => $validated['date_exp'] ?? null,
            ]);
        });

        return redirect()
            ->route('receipts.show', $receiptId)
            ->with('success', 'Detail barang berhasil diperbarui. Perubahan stok menunggu persetujuan.');
    }

    public function destroy(int $receiptId, int $detailId): RedirectResponse
    {
        return DB::transaction(function () use ($receiptId, $detailId): RedirectResponse {
            $receipt = ReceiptHistory::query()
                ->whereKey($receiptId)
                ->lockForUpdate()
                ->firstOrFail();
            $this->ensureReceiptEditable($receipt);
            $detail = $receipt->details()
                ->lockForUpdate()
                ->findOrFail($detailId);
            $batches = BatchStock::query()
                ->where('receipt_detail_id', $detail->id)
                ->lockForUpdate()
                ->get();

            if ($batches->contains(fn (BatchStock $batch): bool => $batch->hasBeenUsed())) {
                return redirect()
                    ->route('receipts.show', $receipt->id)
                    ->with('error', 'Barang tidak dapat dihapus karena stok batch sudah digunakan.');
            }

            $batches->each(fn (BatchStock $batch) => $batch->delete());
            $detail->delete();

            return redirect()
                ->route('receipts.show', $receipt->id)
                ->with('success', 'Barang berhasil dihapus dari penerimaan.');
        });
    }

    private function ensureReceiptEditable(ReceiptHistory $receipt): void
    {
        abort_unless(
            Auth::user()?->role === 'admin_logistik'
                && in_array($receipt->status, ['draft', 'rejected'], true),
            403,
            'Detail hanya dapat diubah admin logistik saat penerimaan masih berupa draf atau ditolak.',
        );
    }
}
