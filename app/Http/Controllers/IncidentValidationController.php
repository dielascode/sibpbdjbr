<?php

namespace App\Http\Controllers;

use App\Models\IncidentReport;
use Illuminate\Http\Request;

class IncidentValidationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');

        $reports = IncidentReport::query()
            ->when($status !== 'all', fn ($q) => $q->where('validation_status', $status))
            ->latest('date')
            ->paginate(10)
            ->withQueryString();

        $counts = IncidentReport::selectRaw('validation_status, COUNT(*) as total')
            ->groupBy('validation_status')
            ->pluck('total', 'validation_status');

        return view('admin.pusdalops.validation.index', compact('reports', 'counts', 'status'));
    }

    public function approve(IncidentReport $incidentReport)
    {
        abort_unless($incidentReport->validation_status === 'pending', 403);

        $incidentReport->forceFill([
            'validation_status' => 'approved',
            'validation_note'   => null,
            'validated_by'      => auth()->id(),
            'validated_at'      => now(),
        ])->save();

        return redirect()->route('validations.index')
            ->with('success', 'Laporan berhasil divalidasi.');
    }

    public function reject(Request $request, IncidentReport $incidentReport)
    {
        abort_unless($incidentReport->validation_status === 'pending', 403);

        $data = $request->validate([
            'validation_note' => 'required|string|min:5|max:1000',
        ]);

        $incidentReport->forceFill([
            'validation_status' => 'rejected',
            'validation_note'   => $data['validation_note'],
            'validated_by'      => auth()->id(),
            'validated_at'      => now(),
        ])->save();

        return redirect()->route('validations.index')
            ->with('success', 'Laporan ditolak dan dikembalikan ke admin.');
    }
}