<?php

namespace App\Http\Controllers;

use App\Models\ExpenseHistory;
use App\Models\IncidentReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExpenseHistoryController extends Controller
{
    public function index(Request $request)
    {
        $query = ExpenseHistory::with([
            'incidentReport',
            'user',
        ]);

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('expen_number', 'like', "%{$search}%")
                    ->orWhere('recipient', 'like', "%{$search}%")
                    ->orWhereHas('incidentReport', function ($incidentQuery) use ($search) {
                        $incidentQuery->where('title', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }

        $expenses = $query
            ->latest('date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.logistic.expense.index',
            compact('expenses')
        );
    }

    public function create()
    {
        $incidentReports = IncidentReport::with(['incident', 'village', 'subdistrict'])
            ->latest('date')
            ->get();

        return view('admin.logistic.expense.create', compact('incidentReports'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'incident_reports_id' => [
                'required',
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
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:4048'
            ],

            'document' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx',
                'max:10420'
            ],
        ]);
        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');
            $validated['photo'] = $photo->storeAs('expenses/photos', time() . '_' . $photo->getClientOriginalName(), 'public');
        }
        if ($request->hasFile('document')) {
            $doc = $request->file('document');
            $validated['document'] = $doc->storeAs('expenses/documents', time() . '_' . $doc->getClientOriginalName(), 'public');
        }
        
        do {
            $number = 'EXP-' .
                str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT) .
                '-' .
                str_pad(rand(0, 999), 3, '0', STR_PAD_LEFT);
        } while (
            ExpenseHistory::where('expen_number', $number)->exists()
        );

        
        $expense = ExpenseHistory::create([
            'expen_number' => $number,
            'date' => $validated['date'],
            'incident_reports_id' => $validated['incident_reports_id'],
            'user_id' => Auth::id(),
            'recipient' => $validated['recipient'],
            'desc' => $validated['desc'] ?? null,
            'photo' => $validated['photo'] ?? null,
            'document' => $validated['document'] ?? null,
        ]);

        return redirect()
            ->route('expenses.show', $expense->id)
            ->with('success', 'Data pengeluaran berhasil dibuat.');
    }


public function edit(ExpenseHistory $expense)
{
    $incidentReports = IncidentReport::with(['incident', 'village', 'subdistrict'])
        ->latest('date')
        ->get();

    return view('admin.logistic.expense.edit', compact('expense', 'incidentReports'));
}

public function update(Request $request, ExpenseHistory $expense)
{
    $validated = $request->validate([
        'date'                => ['required', 'date'],
        'incident_reports_id' => ['required', 'exists:incident_reports,id'],
        'recipient'           => ['required', 'string', 'max:150'],
        'desc'                => ['nullable', 'string'],
        'photo'               => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:4096'],
        'document'            => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
    ]);

    // Foto: ganti > hapus > biarkan
    if ($request->hasFile('photo')) {
        if ($expense->photo) {
            Storage::disk('public')->delete($expense->photo);
        }
        $photo = $request->file('photo');
        $validated['photo'] = $photo->storeAs('expenses/photos', time() . '_' . $photo->getClientOriginalName(), 'public');
    } elseif ($request->boolean('remove_photo') && $expense->photo) {
        Storage::disk('public')->delete($expense->photo);
        $validated['photo'] = null;
    }

    // Dokumen: ganti > hapus > biarkan
    if ($request->hasFile('document')) {
        if ($expense->document) {
            Storage::disk('public')->delete($expense->document);
        }
        $doc = $request->file('document');
        $validated['document'] = $doc->storeAs('expenses/documents', time() . '_' . $doc->getClientOriginalName(), 'public');
    } elseif ($request->boolean('remove_document') && $expense->document) {
        Storage::disk('public')->delete($expense->document);
        $validated['document'] = null;
    }

    $expense->update($validated);

   return redirect()
    ->route('expenses.show', $expense->id)
    ->with('success', 'Data pengeluaran berhasil diperbarui.');
}
    public function show($id)
    {
        $expense = ExpenseHistory::with([
            'incidentReport.incident',
            'user',
            'details.item',
            'details.package',
            'incidentReport.village',
            'incidentReport.subdistrict',
            'details.unit',
            'details.batches.batch',
        ])->findOrFail($id);

        return view(
            'admin.logistic.expense.show',
            compact('expense')
        );
    }

    /**
     * Menampilkan file lampiran (foto atau dokumen) pengeluaran barang secara aman.
     */
    public function attachment(ExpenseHistory $expense, string $type): BinaryFileResponse
    {
        $rawPath = $type === 'photo' ? $expense->photo : $expense->document;

        abort_if(blank($rawPath), 404);

        $path = ltrim(preg_replace('#^(?:public/|storage/)#', '', (string) $rawPath), '/');

        foreach (['public', 'local'] as $diskName) {
            $disk = Storage::disk($diskName);
            if ($disk->exists($path)) {
                return response()->file($disk->path($path));
            }
        }

        abort(404);
    }

    public function destroy(int $id)
    {
        // Hanya Admin Logistik dan Super Admin yang boleh menghapus.
        abort_unless(
            in_array(Auth::user()?->role, ['admin_logistik', 'super_admin'], true),
            403
        );

        $filesToDelete = [];

        $result = DB::transaction(function () use ($id, &$filesToDelete) {
            $expense = ExpenseHistory::query()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Hanya permintaan yang belum disetujui yang boleh dihapus.
            if (!in_array($expense->status, ['pending', 'rejected'], true)) {
                return redirect()
                    ->route('expenses.index')
                    ->with('error', 'Pengeluaran tidak dapat dihapus karena statusnya tidak memungkinkan.');
            }

            // Catat lampiran untuk dihapus setelah transaksi database berhasil.
            if ($expense->photo) {
                $filesToDelete[] = $expense->photo;
            }

            if ($expense->document) {
                $filesToDelete[] = $expense->document;
            }

            // Hapus detail barang yang berkaitan dengan pengeluaran.
            $expense->details()->delete();

            // Hapus data utama pengeluaran.
            $expense->delete();

            return null;
        });

        // Hapus file setelah transaksi database berhasil.
        foreach ($filesToDelete as $path) {
            Storage::disk('public')->delete($path);
        }

        if ($result instanceof \Illuminate\Http\RedirectResponse) {
            return $result;
        }

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Data pengeluaran berhasil dihapus.');
    }




    public function approve(Request $request, ExpenseHistory $expense)
    {
        // Hanya Kepala Divisi Logistik yang boleh menyetujui.
        abort_unless(
            $request->user()->role === 'kepala_logistik',
            403
        );

        // Periksa apakah pengeluaran sudah diproses.
        if ($expense->status !== 'pending') {
            return back()->with(
                'error',
                'Pengeluaran ini sudah diproses.'
            );
        }

        // Periksa apakah sudah ada barang yang dikeluarkan.
        if (!$expense->details()->exists()) {
            return back()->with(
                'error',
                'Pengeluaran belum dapat disetujui karena belum ada barang yang dikeluarkan.'
            );
        }

        // Jika semua validasi terpenuhi, setujui pengeluaran.
        $expense->status = 'approved';
        $expense->approved_by = $request->user()->id;
        $expense->approved_at = now();
        $expense->rejection_reason = null;
        $expense->save();

        return redirect()
            ->route('expenses.show', $expense->id)
            ->with('success', 'Pengeluaran berhasil diterima.');
    }


    public function reject(Request $request, ExpenseHistory $expense)
    {
        abort_unless(
            $request->user()->role === 'kepala_logistik',
            403
        );

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:1000'],
        ]);

        if ($expense->status !== 'pending') {
            return back()->with('error', 'Pengeluaran ini sudah diproses.');
        }

        $expense->status = 'rejected';
        $expense->approved_by = $request->user()->id;
        $expense->approved_at = now();
        $expense->rejection_reason = $validated['rejection_reason'];
        $expense->save();

        return redirect()
            ->route('expenses.show', $expense->id)
            ->with('success', 'Pengeluaran berhasil ditolak.');
    }

}
