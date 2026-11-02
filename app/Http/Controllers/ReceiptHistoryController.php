<?php

namespace App\Http\Controllers;

use App\Models\BatchStock;
use App\Models\ReceiptHistory;
use App\Models\Source;
use App\Models\Storage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage as FileStorage;

class ReceiptHistoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $data = ReceiptHistory::with([
            'source',
            'storage',
            'user',
        ])
            ->when($search, function ($query) use ($search) {
                $query->where('rec_number', 'like', '%'.$search.'%')
                    ->orWhereHas('source', function ($q) use ($search) {
                        $q->where('name', 'like', '%'.$search.'%');
                    })
                    ->orWhereHas('storage', function ($q) use ($search) {
                        $q->where('name', 'like', '%'.$search.'%');
                    });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.logistic.receipt.index',
            compact('data', 'search')
        );
    }

    public function create()
    {
        $sources = Source::all();
        $storages = Storage::all();

        return view(
            'admin.logistic.receipt.create',
            compact('sources', 'storages')
        );
    }

    public function store(Request $request)
    {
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
            'photo'    => [
                'nullable', 'image', 
                'mimes:jpg,jpeg,png', 'max:4096'],

            'document' => [
                'nullable', 'file', 
                'mimes:pdf,doc,docx', 'max:10240'],
        ], [
            'date.required' => 'Tanggal penerimaan wajib diisi.',
            'date.date' => 'Format tanggal tidak valid.',
            'date.before_or_equal' => 'Tanggal penerimaan tidak boleh lebih dari hari ini.',

            'source_id.required' => 'Sumber penerimaan wajib dipilih.',
            'source_id.exists' => 'Sumber penerimaan tidak valid.',

            'storage_id.required' => 'Gudang penyimpanan wajib dipilih.',
            'storage_id.exists' => 'Gudang penyimpanan tidak valid.',

            'desc.string' => 'Keterangan harus berupa teks.',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('receipts/photos', 'public');
        }
        if ($request->hasFile('document')) {
            $validated['document'] = $request->file('document')->store('receipts/documents', 'public');
        }

        do {
            $number = random_int(0, 999999);

            $digits = str_pad($number, 6, '0', STR_PAD_LEFT);

            $recNumber = 'RC-'
                .substr($digits, 0, 3)
                .'-'
                .substr($digits, 3, 3);
        } while (
            ReceiptHistory::where('rec_number', $recNumber)->exists()
        );

        $validated['rec_number'] = $recNumber;

        // User yang sedang login
        $validated['user_id'] = 2;
        //$validated['user_id'] = auth()->id();
        // $validated['user_id'] = Auth::user();

        $receipt = ReceiptHistory::create($validated);

        return redirect()
            ->route('receipts.show', $receipt->id)
            ->with('success', 'Data penerimaan berhasil dibuat.');
    }

    public function show($id)
    {
        $receipt = ReceiptHistory::with([
            'source',
            'storage',
            'user',
            'details.item',
            'details.unit',
        ])->findOrFail($id);

        return view(
            'admin.logistic.receipt.show',
            compact('receipt')
        );
    }

    public function edit(int $id): View
    {
        $receipt = ReceiptHistory::findOrFail($id);

        $sources = Source::orderBy('name')->get();
        $storages = Storage::orderBy('name')->get();

        return view(
            'admin.logistic.receipt.edit',
            compact(
                'receipt',
                'sources',
                'storages'
            )
        );
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $receipt = ReceiptHistory::findOrFail($id);

        $validated = $request->validate([
            'rec_number' => [
                'required',
                'string',
                'max:50',
                'unique:receipt_histories,rec_number,'.$receipt->id,
            ],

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
        ], [
            'rec_number.required' => 'Nomor penerimaan wajib diisi.',
            'rec_number.max' => 'Nomor penerimaan maksimal 50 karakter.',
            'rec_number.unique' => 'Nomor penerimaan sudah digunakan.',

            'date.required' => 'Tanggal penerimaan wajib diisi.',
            'date.date' => 'Format tanggal tidak valid.',
            'date.before_or_equal' => 'Tanggal penerimaan tidak boleh lebih dari hari ini.',

            'source_id.required' => 'Sumber penerimaan wajib dipilih.',
            'source_id.exists' => 'Sumber penerimaan tidak valid.',

            'storage_id.required' => 'Gudang penyimpanan wajib dipilih.',
            'storage_id.exists' => 'Gudang penyimpanan tidak valid.',

            'desc.string' => 'Keterangan harus berupa teks.',
        ]);

            foreach (['photo' => 'receipts/photos', 'document' => 'receipts/documents'] as $field => $dir) {
        if ($request->hasFile($field)) {
            if ($receipt->$field) {
                FileStorage::disk('public')->delete($receipt->$field);
            }
            $validated[$field] = $request->file($field)->store($dir, 'public');
        } elseif ($request->boolean("remove_$field") && $receipt->$field) {
            FileStorage::disk('public')->delete($receipt->$field);
            $validated[$field] = null;
        }
    }

        DB::transaction(function () use ($id, $validated): void {
            $receipt = ReceiptHistory::query()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $detailIds = $receipt->details()->pluck('id');
            $batches = BatchStock::query()
                ->whereIn('receipt_detail_id', $detailIds)
                ->lockForUpdate()
                ->get();

            if ($batches->contains(fn (BatchStock $batch): bool => $batch->date_exp !== null && $batch->date_exp < $validated['date'])) {
                throw ValidationException::withMessages([
                    'date' => 'Tanggal penerimaan tidak boleh setelah tanggal kedaluwarsa barang.',
                ]);
            }

            $receipt->update($validated);

            BatchStock::query()
                ->whereIn('receipt_detail_id', $detailIds)
                ->update(['date_in' => $validated['date']]);
        });

        return redirect()
            ->route('receipts.show', $id)
            ->with('success', 'Data penerimaan berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        return DB::transaction(function () use ($id): RedirectResponse {
            $receipt = ReceiptHistory::query()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            $detailIds = $receipt->details()->pluck('id');
            $batches = BatchStock::query()
                ->whereIn('receipt_detail_id', $detailIds)
                ->lockForUpdate()
                ->get();

            if ($batches->contains(fn (BatchStock $batch): bool => $batch->hasBeenUsed())) {
                return redirect()
                    ->route('receipts.show', $receipt->id)
                    ->with('error', 'Penerimaan tidak dapat dihapus karena sebagian stok batch sudah digunakan.');
            }

            $batches->each(fn (BatchStock $batch) => $batch->delete());
            foreach ([$receipt->photo, $receipt->document] as $path) {
                if ($path) {
                    FileStorage::disk('public')->delete($path);
                }
            }
            $receipt->delete();

            return redirect()
                ->route('receipts.index')
                ->with('success', 'Data penerimaan berhasil dihapus.');
        });
    }
}
