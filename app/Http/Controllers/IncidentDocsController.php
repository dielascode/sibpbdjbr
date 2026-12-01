<?php

namespace App\Http\Controllers;

use App\Models\IncidentDocs;
use App\Models\IncidentReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class IncidentDocsController extends Controller
{
    public function show(IncidentDocs $incidentDoc): BinaryFileResponse
    {
        $disk = Storage::disk('public');

        if (! $disk->exists($incidentDoc->file_path)) {
            abort(404, 'Dokumen insiden tidak ditemukan.');
        }

        return response()->file($disk->path($incidentDoc->file_path));
    }
    public function create(IncidentReport $incidentReport): View
    {
        return view(
            'admin.pusdalops.incident.incident_docs.create',
            compact('incidentReport')
        );
    }

    public function store(Request $request, IncidentReport $incidentReport): RedirectResponse
    {
        $validated = $request->validate([
            'file_path' => [
                'required',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp,gif,bmp',
                'max:20480',
            ],
        ]);

        $validated['file_path'] = $this->storeUploadedDocument($request->file('file_path'));
        $validated['incident_reports_id'] = $incidentReport->id;
        $validated['user_id'] = auth()->id() ?? $incidentReport->user_id;

        IncidentDocs::create($validated);

        return redirect()
            ->route('incident_reports.show', $incidentReport->id)
            ->with('success', 'Dokumen insiden berhasil ditambahkan.');
    }

    public function edit(IncidentDocs $incidentDoc): View
    {
        return view(
            'admin.pusdalops.incident.incident_docs.edit',
            compact('incidentDoc')
        );
    }

    public function update(Request $request, IncidentDocs $incidentDoc): RedirectResponse
    {
        $validated = $request->validate([
            'file_path' => [
                'nullable',
                'file',
                'mimes:pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,webp,gif,bmp',
                'max:20480',
            ],
        ]);

        $oldFilePath = $incidentDoc->file_path;

        if ($request->hasFile('file_path')) {
            $validated['file_path'] = $this->storeUploadedDocument(
                $request->file('file_path'),
                $oldFilePath
            );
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

    public function destroy(IncidentDocs $incidentDoc): RedirectResponse
    {
        $incidentReportId = $incidentDoc->incident_reports_id;
        $filePath = $incidentDoc->file_path;

        $incidentDoc->delete();

        if ($filePath) {
            Storage::disk('public')->delete($filePath);
        }

        return redirect()
            ->route('incident_reports.show', $incidentReportId)
            ->with('success', 'Dokumen insiden berhasil dihapus.');
    }

    private function storeUploadedDocument(UploadedFile $file, ?string $ignorePath = null): string
    {
        $baseName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();
        $safeBaseName = trim((string) preg_replace('/[^\pL\pN\s._-]/u', '_', $baseName));

        if ($safeBaseName === '') {
            $safeBaseName = 'dokumen';
        }

        $disk = Storage::disk('public');
        $fileName = $extension !== '' ? "{$safeBaseName}.{$extension}" : $safeBaseName;
        $targetPath = "incident-docs/{$fileName}";
        $counter = 1;

        while ($targetPath !== $ignorePath && $disk->exists($targetPath)) {
            $fileName = $extension !== '' ? "{$safeBaseName}-{$counter}.{$extension}" : "{$safeBaseName}-{$counter}";
            $targetPath = "incident-docs/{$fileName}";
            $counter++;
        }

        $storedPath = $file->storeAs('incident-docs', $fileName, 'public');

        if ($storedPath === false) {
            throw new RuntimeException('Dokumen insiden gagal disimpan.');
        }

        return $storedPath;
    }
}
