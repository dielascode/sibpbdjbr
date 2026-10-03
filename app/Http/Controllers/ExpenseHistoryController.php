<?php

namespace App\Http\Controllers;

use App\Models\ExpenseHistory;
use App\Models\IncidentReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
        $incidentReports = IncidentReport::orderBy('id', 'desc')->get();

        return view(
            'admin.logistic.expense.create',
            compact('incidentReports')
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
        ]);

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
            'user_id' => 2,
            // 'user_id' => Auth::user(),
            'recipient' => $validated['recipient'],
            'desc' => $validated['desc'] ?? null,
        ]);

        return redirect()
            ->route('expenses.show', $expense->id)
            ->with('success', 'Data pengeluaran berhasil dibuat.');
    }

    public function edit($id)
    {
        $expense = ExpenseHistory::findOrFail($id);

        $incidentReports = IncidentReport::orderBy('created_at', 'desc')->get();

        return view(
            'admin.logistic.expense.edit',
            compact('expense', 'incidentReports')
        );
    }

    public function update(Request $request, $id)
    {
        $expense = ExpenseHistory::findOrFail($id);

        $validated = $request->validate([
            'date' => ['required', 'date', 'before_or_equal:today'],
            'incident_reports_id' => ['required', 'exists:incident_reports,id'],
            'recipient' => ['required', 'string', 'max:150'],
            'desc' => ['nullable', 'string'],
        ], [
            'date.before_or_equal' => 'Tanggal pengeluaran tidak boleh lebih dari hari ini.',
        ]);

        $expense->update($validated);

        return redirect()
            ->route('expenses.show', $expense->id)
            ->with('success', 'Data pengeluaran berhasil diperbarui.');
    }

    public function show($id)
    {
        $expense = ExpenseHistory::with([
            'incidentReport',
            'user',
            'details.item',
            'details.package',
            'details.unit',
            'details.batches.batch',
        ])->findOrFail($id);

        return view(
            'admin.logistic.expense.show',
            compact('expense')
        );
    }
}
