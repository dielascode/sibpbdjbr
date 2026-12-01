<?php

namespace App\Http\Controllers;

use App\Models\IncidentReport;
use App\Models\TrcAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TrcAssignmentController extends Controller
{
    public function store(Request $request, IncidentReport $incidentReport)
    {
        // Pastikan hanya Admin Pusdalops yang membuat penugasan.
        abort_unless(
            $request->user()->role === 'admin_pusdalop',
            403,
            'Anda tidak memiliki akses membuat penugasan TRC.'
        );

        // Penugasan hanya boleh dibuat dari laporan yang disetujui.
        abort_unless(
            $incidentReport->validation_status === 'approved',
            403,
            'Laporan kejadian belum disetujui.'
        );
        if ($incidentReport->trcAssignments()->exists()) {
            return back()
                ->withInput()
                ->withErrors([
                    'trc_assignment' => 'Laporan kejadian ini sudah memiliki penugasan TRC.'
                ]);
        }

        $validated = $request->validate([
            'leader_id' => ['required', 'integer', 'exists:users,id'],
            'member_ids' => ['nullable', 'array'],
            'member_ids.*' => ['integer', 'distinct', 'exists:users,id'],
            'priority' => ['required', 'in:low,medium,high,urgent'],
            'instructions' => ['nullable', 'string', 'max:2000'],
        ]);

        // Gabungkan ketua dan anggota, lalu hilangkan ID yang duplikat.
        $memberIds = array_unique(array_merge(
            [$validated['leader_id']],
            $validated['member_ids'] ?? []
        ));

        // Pastikan semua akun yang dipilih adalah anggota TRC aktif.
        $eligibleUsers = User::query()
            ->where('role', 'trc')
            ->where('is_active', true)
            ->whereIn('id', $memberIds)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (count($eligibleUsers) !== count($memberIds)) {
            return back()
                ->withInput()
                ->withErrors([
                    'member_ids' => 'Pastikan semua anggota yang dipilih merupakan akun TRC aktif.',
                ]);
        }

        return DB::transaction(function () use (
            $incidentReport,
            $request,
            $validated,
            $memberIds
        ) {
            // Buat nomor penugasan yang unik.
            do {
                $assignmentNumber = 'ST-TRC-'
                    . now()->format('YmdHis')
                    . '-'
                    . Str::upper(Str::random(4));
            } while (
                TrcAssignment::where(
                    'assignment_number',
                    $assignmentNumber
                )->exists()
            );

            $assignment = TrcAssignment::create([
                'assignment_number' => $assignmentNumber,
                'incident_report_id' => $incidentReport->id,
                'assigned_by' => $request->user()->id,
                'priority' => $validated['priority'],
                'instructions' => $validated['instructions'] ?? null,
                'status' => 'new',
                'assigned_at' => now(),
            ]);

            // Simpan ketua dan anggota ke tabel relasi.
            foreach ($memberIds as $userId) {
                $assignment->members()->create([
                    'user_id' => $userId,
                    'member_role' => (int) $userId === (int) $validated['leader_id']
                        ? 'leader'
                        : 'member',
                ]);
            }

            // Catat riwayat awal penugasan.
            $assignment->statusHistories()->create([
                'changed_by' => $request->user()->id,
                'previous_status' => null,
                'new_status' => 'new',
                'event_type' => 'assignment_created',
                'note' => 'Penugasan TRC dibuat oleh Admin Pusdalops.',
            ]);

            return redirect()
                ->route('incident_reports.show', $incidentReport->id)
                ->with(
                    'success',
                    'Penugasan TRC berhasil dibuat. Nomor: ' . $assignmentNumber
                );
        });
    }
}
