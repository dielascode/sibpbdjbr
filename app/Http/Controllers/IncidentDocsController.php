<?php

namespace App\Http\Controllers;

use App\Models\IncidentDocs;
use App\Models\IncidentReport;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class IncidentDocsController extends Controller
{
    public function create(): View
    {
        $incidentReports = IncidentReport::with(['event', 'incident'])
            ->latest('date')
            ->get();
        $users = User::orderBy('name')->get();

        return view(
            'admin.pusdalops.incident.incident_docs.create',
            compact('incidentReports', 'users')
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'incident_reports_id' => [
                'required',
                'exists:incident_reports,id',
            ],
            'user_id' => [
                'required',
                'exists:users,id',
            ],
            'file_path' => [
                'required',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp,gif,bmp',
                'max:20480',
            ],
        ]);

        $filePath = $request->file('file_path')->store('incident-docs', 'public');

        if ($filePath === false) {
            throw new RuntimeException('Dokumen insiden gagal disimpan.');
        }

        $validated['file_path'] = $filePath;
        $incidentDoc = IncidentDocs::create($validated);

        return redirect()
            ->route('incident_reports.show', $incidentDoc->incident_reports_id)
            ->with('success', 'Dokumen insiden berhasil ditambahkan.');
    }

    public function edit(IncidentDocs $incidentDoc): View
    {
        $incidentReports = IncidentReport::with(['event', 'incident'])
            ->latest('date')
            ->get();
        $users = User::orderBy('name')->get();

        return view(
            'admin.pusdalops.incident.incident_docs.edit',
            compact('incidentDoc', 'incidentReports', 'users')
        );
    }

    public function update(Request $request, IncidentDocs $incidentDoc): RedirectResponse
    {
        $validated = $request->validate([
            'incident_reports_id' => [
                'required',
                'exists:incident_reports,id',
            ],
            'user_id' => [
                'required',
                'exists:users,id',
            ],
            'file_path' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp,gif,bmp',
                'max:20480',
            ],
        ]);

        $oldFilePath = $incidentDoc->file_path;

        if ($request->hasFile('file_path')) {
            $filePath = $request->file('file_path')->store('incident-docs', 'public');

            if ($filePath === false) {
                throw new RuntimeException('Dokumen insiden gagal disimpan.');
            }

            $validated['file_path'] = $filePath;
        } else {
            unset($validated['file_path']);
        }

        $incidentDoc->update($validated);

        if ($incidentDoc->file_path !== $oldFilePath) {
            Storage::disk('public')->delete($oldFilePath);
        }

        return redirect()
            ->route('incident_reports.show', $incidentDoc->incident_reports_id)
            ->with('success', 'Dokumen insiden berhasil diperbarui.');
    }
}
