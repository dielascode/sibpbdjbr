<?php

namespace App\Http\Middleware;

use App\Models\IncidentReport;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIncidentApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $report = $request->route('incidentReport');

        if ($report && ! $report instanceof IncidentReport) {
            $report = IncidentReport::findOrFail($report);
        }

        if ($report && ! $report->isApproved()) {
            return redirect()
                ->route('incident_reports.show', $report)
                ->with('error', 'Laporan belum divalidasi kepala bidang, detail belum bisa diisi.');
        }

        return $next($request);
    }
}