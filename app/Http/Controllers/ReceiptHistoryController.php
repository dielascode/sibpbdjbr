<?php

namespace App\Http\Controllers;

use App\Models\ReceiptHistory;
use App\Models\Source;
use App\Models\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReceiptHistoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $data = ReceiptHistory::with([
            'source',
            'storage',
            'user'
        ])
            ->when($search, function ($query) use ($search) {
                $query->where('rec_number', 'like', '%' . $search . '%')
                    ->orWhereHas('source', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('storage', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%');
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
            'date.required' => 'Tanggal penerimaan wajib diisi.',
            'date.date' => 'Format tanggal tidak valid.',

            'source_id.required' => 'Sumber penerimaan wajib dipilih.',
            'source_id.exists' => 'Sumber penerimaan tidak valid.',

            'storage_id.required' => 'Gudang penyimpanan wajib dipilih.',
            'storage_id.exists' => 'Gudang penyimpanan tidak valid.',

            'desc.string' => 'Keterangan harus berupa teks.',
        ]);

        do {
            $number = random_int(0, 999999);

            $digits = str_pad($number, 6, '0', STR_PAD_LEFT);

            $recNumber = 'RC-'
                . substr($digits, 0, 3)
                . '-'
                . substr($digits, 3, 3);
        } while (
            ReceiptHistory::where('rec_number', $recNumber)->exists()
        );

        $validated['rec_number'] = $recNumber;

        // User yang sedang login
        $validated['user_id'] = 2;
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

    public function edit($id)
    {
        $receipt = ReceiptHistory::findOrFail($id);

        $sources = Source::all();
        $storages = Storage::all();

        return view(
            'admin.logistic.receipt.edit',
            compact(
                'receipt',
                'sources',
                'storages'
            )
        );
    }

    public function update(Request $request, $id)
    {
        $receipt = ReceiptHistory::findOrFail($id);

        $validated = $request->validate([
            'rec_number' => [
                'required',
                'string',
                'max:50',
                'unique:receipt_histories,rec_number,' . $receipt->id,
            ],

            'date' => [
                'required',
                'date',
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

            'source_id.required' => 'Sumber penerimaan wajib dipilih.',
            'source_id.exists' => 'Sumber penerimaan tidak valid.',

            'storage_id.required' => 'Gudang penyimpanan wajib dipilih.',
            'storage_id.exists' => 'Gudang penyimpanan tidak valid.',

            'desc.string' => 'Keterangan harus berupa teks.',
        ]);

        $receipt->update($validated);

        return redirect()
            ->route('receipts.show', $receipt->id)
            ->with('success', 'Data penerimaan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $receipt = ReceiptHistory::findOrFail($id);

        $receipt->delete();

        return redirect()
            ->route('receipts.index')
            ->with('success', 'Data penerimaan berhasil dihapus.');
    }
}
