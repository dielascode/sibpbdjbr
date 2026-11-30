<?php

namespace App\Http\Controllers;

use App\Models\BatchStock;
use App\Models\ReceiptHistory;
use App\Models\ReceiptHistoryDetail;
use App\Models\Source;
use App\Models\Storage;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage as FileStorage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReceiptHistoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $validated = $request->validate([
            'status' => ['nullable', Rule::in(['draft', 'pending', 'approved', 'rejected'])],
        ]);

        $data = ReceiptHistory::with([
            'source',
            'storage',
            'user',
        ])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('rec_number', 'like', '%'.$search.'%')
                        ->orWhereHas('source', function ($q) use ($search) {
                            $q->where('name', 'like', '%'.$search.'%');
                        })
                        ->orWhereHas('storage', function ($q) use ($search) {
                            $q->where('name', 'like', '%'.$search.'%');
                        });
                });
            })
            ->when($validated['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $status = $validated['status'] ?? '';
        $totalReceipts = ReceiptHistory::count();
        $receiptsToday = ReceiptHistory::whereDate('date', today())->count();
        $totalSources = ReceiptHistory::whereNotNull('source_id')
            ->distinct()
            ->count('source_id');

        return view(
            'admin.logistic.receipt.index',
            compact(
                'data',
                'search',
                'status',
                'totalReceipts',
                'receiptsToday',
                'totalSources'
            )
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
            'photo' => [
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
            $photo = $request->file('photo');
            $photoName = time() . '_' . $photo->getClientOriginalName();
            $validated['photo'] = $photo->storeAs('receipts/photos', $photoName, 'public');
        }
        if ($request->hasFile('document')) {
            $doc = $request->file('document');
            $docName = time() . '_' . $doc->getClientOriginalName();
            $validated['document'] = $doc->storeAs('receipts/documents', $docName, 'public');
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

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';
        $validated['submitted_at'] = now();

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
            'reviewer',
            'details.item',
            'details.unit',
            'details.batchStock',
        ])->findOrFail($id);

        return view(
            'admin.logistic.receipt.show',
            compact('receipt')
        );
    }

    /**
     * Menampilkan file lampiran (foto atau dokumen) penerimaan barang secara aman.
     */
    public function attachment(ReceiptHistory $receipt, string $type): BinaryFileResponse
    {
        $rawPath = $type === 'photo' ? $receipt->photo : $receipt->document;

        abort_if(blank($rawPath), 404);

        $path = ltrim(preg_replace('#^(?:public/|storage/)#', '', (string) $rawPath), '/');

        foreach (['public', 'local'] as $diskName) {
            $disk = FileStorage::disk($diskName);
            if ($disk->exists($path)) {
                return response()->file($disk->path($path));
            }
        }

        abort(404);
    }

    public function edit(int $id): View
    {
        $receipt = ReceiptHistory::findOrFail($id);

        $this->ensureEditable($receipt);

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
        $this->ensureEditable($receipt);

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
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:4096',
            ],
            'document' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx',
                'max:10240',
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

        $filesToDelete = [];
        foreach (['photo' => 'receipts/photos', 'document' => 'receipts/documents'] as $field => $directory) {
            if ($request->hasFile($field)) {
                if ($receipt->$field) {
                    $filesToDelete[] = $receipt->$field;
                }

                $file = $request->file($field);
                $fileName = time() . '_' . $file->getClientOriginalName();
                $validated[$field] = $file->storeAs($directory, $fileName, 'public');
            } elseif ($request->boolean("remove_$field") && $receipt->$field) {
                $filesToDelete[] = $receipt->$field;
                $validated[$field] = null;
            }
        }

        DB::transaction(function () use ($id, $validated): void {
            $receipt = ReceiptHistory::query()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();
            $this->ensureEditable($receipt);

            $receipt->update($validated);
        });

        foreach ($filesToDelete as $path) {
            FileStorage::disk('public')->delete($path);
        }

        return redirect()
            ->route('receipts.show', $id)
            ->with('success', 'Data penerimaan berhasil diperbarui.');
    }

    public function submit(ReceiptHistory $receipt): RedirectResponse
    {
        abort_unless(
            in_array(Auth::user()?->role, ['super_admin', 'admin_logistik'], true),
            403
        );

        DB::transaction(function () use ($receipt): void {
            $lockedReceipt = ReceiptHistory::query()
                ->whereKey($receipt->id)
                ->lockForUpdate()
                ->firstOrFail();
            $this->ensureEditable($lockedReceipt);
            $this->receiptDetailsForApproval($lockedReceipt);

            $lockedReceipt->update([
                'status' => 'pending',
                'submitted_at' => now(),
            ]);
        });

        return redirect()
            ->route('receipts.show', $receipt)
            ->with('success', 'Penerimaan berhasil diajukan untuk validasi .');
    }

    public function approve(ReceiptHistory $receipt): RedirectResponse
    {
        abort_unless(
            Auth::user()?->role === 'kepala_logistik',
            403
        );

        DB::transaction(function () use ($receipt): void {
            $lockedReceipt = ReceiptHistory::query()
                ->whereKey($receipt->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedReceipt->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya penerimaan yang menunggu validasi yang dapat disetujui.',
                ]);
            }

            $details = $this->receiptDetailsForApproval($lockedReceipt);

            foreach ($details as $detail) {
                BatchStock::create([
                    'item_id' => $detail->item_id,
                    'receipt_detail_id' => $detail->id,
                    'package_detail_id' => null,
                    'batch_number' => $detail->batch_number,
                    'date_in' => $lockedReceipt->date,
                    'date_exp' => $detail->expired_date,
                    'qty_in' => $detail->qty,
                    'qty_avb' => $detail->qty,
                ]);
            }

            $lockedReceipt->update([
                'status' => 'approved',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'rejection_reason' => null,
            ]);
        });

        return redirect()
            ->route('receipts.show', $receipt)
            ->with('success', 'Penerimaan disetujui dan stok barang berhasil dicatat.');
    }

    public function reject(Request $request, ReceiptHistory $receipt): RedirectResponse
    {
        abort_unless(
            Auth::user()?->role === 'kepala_logistik',
            403
        );

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:2000'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
            'rejection_reason.max' => 'Alasan penolakan maksimal 2000 karakter.',
        ]);

        DB::transaction(function () use ($receipt, $validated): void {
            $lockedReceipt = ReceiptHistory::query()
                ->whereKey($receipt->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedReceipt->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya penerimaan yang menunggu validasi yang dapat ditolak.',
                ]);
            }

            $lockedReceipt->update([
                'status' => 'rejected',
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
                'rejection_reason' => $validated['rejection_reason'],
            ]);
        });

        return redirect()
            ->route('receipts.show', $receipt)
            ->with('success', 'Penerimaan ditolak. Admin logistik dapat memperbaiki dan mengajukannya kembali.');
    }

    public function destroy(int $id): RedirectResponse
    {
        return DB::transaction(function () use ($id): RedirectResponse {
            $receipt = ReceiptHistory::query()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();
            $this->ensureEditable($receipt);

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

    private function ensureEditable(ReceiptHistory $receipt): void
    {
        abort_unless(
            in_array(Auth::user()?->role, ['admin_logistik', 'super_admin'], true)
                && in_array($receipt->status, ['pending', 'rejected'], true),
            403,
            'Penerimaan hanya dapat diubah Admin Logistik atau Super Admin selama belum disetujui.',
        );
    }

    private function receiptDetailsForApproval(ReceiptHistory $receipt): Collection
    {
        $details = $receipt->details()
            ->lockForUpdate()
            ->get();

        if ($details->isEmpty()) {
            throw ValidationException::withMessages([
                'details' => 'Tambahkan minimal satu barang sebelum mengajukan validasi.',
            ]);
        }

        $batchNumbers = [];
        foreach ($details as $detail) {
            if (blank($detail->batch_number) || $detail->qty < 1) {
                throw ValidationException::withMessages([
                    'details' => 'Setiap barang harus memiliki nomor batch dan jumlah lebih dari nol.',
                ]);
            }

            if ($detail->expired_date !== null && $detail->expired_date < $receipt->date->format('Y-m-d')) {
                throw ValidationException::withMessages([
                    'details' => 'Tanggal kedaluwarsa tidak boleh sebelum tanggal penerimaan.',
                ]);
            }

            $batchNumbers[] = $detail->batch_number;
        }

        if (count($batchNumbers) !== count(array_unique($batchNumbers))) {
            throw ValidationException::withMessages([
                'details' => 'Nomor batch tidak boleh digunakan lebih dari satu kali dalam penerimaan ini.',
            ]);
        }

        $alreadyUsed = BatchStock::query()
            ->whereIn('batch_number', $batchNumbers)
            ->exists();
        $alreadySubmitted = ReceiptHistoryDetail::query()
            ->whereIn('batch_number', $batchNumbers)
            ->where('receipt_id', '!=', $receipt->id)
            ->exists();

        if ($alreadyUsed || $alreadySubmitted) {
            throw ValidationException::withMessages([
                'details' => 'Salah satu nomor batch sudah digunakan pada penerimaan lain.',
            ]);
        }

        return $details;
    }
}
