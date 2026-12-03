<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TrcAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\TrcSituationReport;
use Illuminate\Support\Facades\Storage;

class TrcController extends Controller
{
    /**
     * Memastikan akun yang mengakses API adalah anggota TRC.
     */
    private function checkTrcAccess(Request $request): User
    {
        $user = $request->user();

        abort_unless(
            $user && $user->role === 'trc' && $user->is_active,
            403,
            'Akses hanya diperbolehkan untuk anggota TRC yang aktif.'
        );
        return $user;
    }

    /**
     * Query penugasan yang hanya melibatkan anggota yang login.
     */
    private function assignmentQuery(User $user)
    {
        return TrcAssignment::query()
            ->whereHas('members', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->with([
                'incidentReport.event',
                'incidentReport.incident',
                'incidentReport.spot',
                'incidentReport.subdistrict',
                'incidentReport.village',
                'incidentReport.user',
                'incidentReport.houseImpact',
                'incidentReport.populationImpact',
                'incidentReport.victim',
                'incidentReport.infrastructureImpacts.infrastructure',
                'incidentReport.otherImpacts',
                'incidentReport.incidentDocs.user',

                'members.user' => function ($query) {
                    $query->select(
                        'id',
                        'name',
                        'role',
                        'position',
                        'phone_number'
                    );
                },

                'assignedBy:id,name,role',

                'statusHistories.changedBy:id,name,role',

                'situationReports.createdBy:id,name,role',

                'resourceRequests.requestedBy:id,name,role',

                'finalReport',
            ]);
    }

    /**
     * GET /api/v1/trc/assignments
     * Menampilkan daftar penugasan anggota yang login.
     */
    public function index(Request $request)
    {
        $user = $this->checkTrcAccess($request);

        $assignments = $this->assignmentQuery($user)
            ->orderByDesc('assigned_at')
            ->paginate(15);

        return response()->json([
            'message' => 'Daftar penugasan TRC berhasil diambil.',
            'data' => $assignments,
        ]);
    }

    /**
     * GET /api/v1/trc/assignments/{id}
     * Menampilkan detail penugasan anggota yang login.
     */
    public function show(Request $request, $id)
    {
        $user = $this->checkTrcAccess($request);

        $assignment = $this->assignmentQuery($user)
            ->whereKey($id)
            ->firstOrFail();

        return response()->json([
            'message' => 'Detail penugasan TRC berhasil diambil.',
            'data' => $assignment,
        ]);
    }

    /**
     * PATCH /api/v1/trc/assignments/{id}/status
     * Mengubah status operasional untuk seluruh anggota tim.
     */
    public function updateStatus(Request $request, $id)
    {
        $user = $this->checkTrcAccess($request);

        $data = $request->validate([
            'status' => [
                'required',
                'in:accepted,departed,arrived,handling',
            ],
            'note' => ['nullable', 'string', 'max:1000'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'accuracy' => ['nullable', 'numeric', 'min:0'],
        ]);

        $result = DB::transaction(function () use ($user, $id, $data) {

            // Ambil penugasan sekaligus mengunci baris selama transaksi.
            $assignment = TrcAssignment::query()
                ->whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Pastikan pengguna merupakan anggota penugasan.
            $isMember = $assignment->members()
                ->where('user_id', $user->id)
                ->exists();

            abort_unless(
                $isMember,
                403,
                'Kamu bukan anggota dari penugasan ini.'
            );

            // Alur perubahan status yang diperbolehkan.
            $allowedTransitions = [
                'new' => 'accepted',
                'accepted' => 'departed',
                'departed' => 'arrived',
                'arrived' => 'handling',
            ];

            $currentStatus = $assignment->status;
            $nextStatus = $data['status'];

            abort_unless(
                isset($allowedTransitions[$currentStatus])
                    && $allowedTransitions[$currentStatus] === $nextStatus,
                422,
                'Perubahan status tidak sesuai dengan urutan penugasan.'
            );

            $previousStatus = $assignment->status;
            $timestamp = now();

            $assignment->status = $nextStatus;

            // Simpan waktu setiap tahapan.
            switch ($nextStatus) {
                case 'accepted':
                    $assignment->accepted_at = $timestamp;
                    break;

                case 'departed':
                    $assignment->departed_at = $timestamp;
                    break;

                case 'arrived':
                    $assignment->arrived_at = $timestamp;
                    break;

                case 'handling':
                    $assignment->handling_started_at = $timestamp;
                    break;
            }

            $assignment->save();

            // Simpan riwayat perubahan status.
            $assignment->statusHistories()->create([
                'changed_by' => $user->id,
                'previous_status' => $previousStatus,
                'new_status' => $nextStatus,
                'event_type' => 'status_changed',
                'note' => $data['note'] ?? null,
                'latitude' => $data['latitude'] ?? null,
                'longitude' => $data['longitude'] ?? null,
                'accuracy' => $data['accuracy'] ?? null,
            ]);

            return $assignment;
        });

        $result->load([
            'members.user:id,name,role,position,phone_number',
            'statusHistories.changedBy:id,name,role',
        ]);

        return response()->json([
            'message' => 'Status penugasan berhasil diperbarui untuk seluruh tim.',
            'data' => $result,
        ]);
    }
        /**
     * POST /api/v1/trc/assignments/{id}/situation-reports
     * Menyimpan update situasi beserta dokumentasi foto.
     */
    public function storeSituationReport(Request $request, $id)
    {
        $user = $this->checkTrcAccess($request);

        // Pastikan penugasan tersedia dan pengguna merupakan anggotanya.
        $assignment = TrcAssignment::query()
            ->whereKey($id)
            ->firstOrFail();

        abort_unless(
            $assignment->members()->where('user_id', $user->id)->exists(),
            403,
            'Kamu bukan anggota dari penugasan ini.'
        );

        // Validasi data utama dan file dokumentasi.
        $data = $request->validate([
            'situation' => ['required', 'string'],
            'impact_update' => ['nullable', 'string'],
            'handling_update' => ['nullable', 'string'],
            'obstacles' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'reported_at' => ['nullable', 'date'],
            'report_data' => ['nullable', 'string'],
            'photo_metadata' => ['nullable', 'string'],
            'photos' => ['nullable', 'array'],
            'photos.*' => [
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
        ]);

        // report_data dikirim sebagai JSON string karena request multipart.
        $reportData = [];

        if (!empty($data['report_data'])) {
            $decoded = json_decode($data['report_data'], true);

            if (!is_array($decoded)) {
                return response()->json([
                    'message' => 'Format rincian laporan tidak valid.',
                ], 422);
            }

            $reportData = $decoded;
        }

        // Metadata foto memiliki urutan yang sama dengan photos.
        $photoMetadata = [];

        if (!empty($data['photo_metadata'])) {
            $decoded = json_decode($data['photo_metadata'], true);

            if (!is_array($decoded)) {
                return response()->json([
                    'message' => 'Format metadata foto tidak valid.',
                ], 422);
            }

            $photoMetadata = $decoded;
        }

        // Simpan file foto ke storage/app/public/trc/situation-reports.
        $attachments = [];

        foreach ($request->file('photos', []) as $index => $photo) {
            $path = $photo->store(
                'trc/situation-reports',
                'public'
            );

            $metadata = $photoMetadata[$index] ?? [];

            $attachments[] = [
                'path' => $path,
                'url' => Storage::disk('public')->url($path),
                'file_name' => $photo->getClientOriginalName(),
                'caption' => $metadata['caption'] ?? '',
                'at' => $metadata['at'] ?? null,
                'location' => $metadata['location'] ?? null,
            ];
        }

        // Simpan laporan ke database.
        $report = TrcSituationReport::create([
            'assignment_id' => $assignment->id,
            'created_by' => $user->id,
            'situation' => $data['situation'],
            'impact_update' => $data['impact_update'] ?? null,
            'handling_update' => $data['handling_update'] ?? null,
            'obstacles' => $data['obstacles'] ?? null,
            'latitude' => $data['latitude'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'reported_at' => $data['reported_at'] ?? now(),
            'report_data' => $reportData,
            'attachments' => $attachments,
        ]);

        $report->load('createdBy:id,name,role');

        return response()->json([
            'message' => 'Update situasi berhasil disimpan.',
            'data' => $report,
        ], 201);
    }
        /**
     * POST /api/v1/trc/assignments/{id}/resource-requests
     * Menyimpan pengajuan kebutuhan dari anggota TRC.
     */
    public function storeResourceRequest(Request $request, $id)
    {
        $user = $this->checkTrcAccess($request);

        // Pastikan penugasan tersedia dan pengguna merupakan anggotanya.
        $assignment = TrcAssignment::query()
            ->whereKey($id)
            ->firstOrFail();

        abort_unless(
            $assignment->members()->where('user_id', $user->id)->exists(),
            403,
            'Kamu bukan anggota dari penugasan ini.'
        );

        // Validasi data pengajuan dan dokumentasi.
        $data = $request->validate([
            'category' => [
                'required',
                'string',
                'in:Logistik,Peralatan',
            ],

            'item_name' => ['required', 'string', 'max:255'],
            'item_id' => [
                'required',
                'integer',
                'exists:items,id',
            ],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit' => ['required', 'string', 'max:50'],
            'priority' => ['required', 'in:Tinggi,Sedang,Rendah'],
            'purpose' => ['required', 'string'],
            'location' => ['nullable', 'string', 'max:255'],
            'needed_at' => ['nullable', 'date'],
            'note' => ['nullable', 'string'],
            'photo_metadata' => ['nullable', 'string'],
            'photos' => ['nullable', 'array'],
            'photos.*' => [
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
        ]);
        $selectedItem = null;

        if (!empty($data['item_id'])) {
            $selectedItem = \App\Models\Item::with(['category', 'unit'])
                ->where('is_active', true)
                ->findOrFail($data['item_id']);
            if ($selectedItem->category?->trc_category !== $data['category']) {
                throw ValidationException::withMessages([
                    'item_id' => [
                        'Barang yang dipilih tidak sesuai dengan kelompok permintaan TRC.',
                    ],
                ]);
            }

            $availableStock = DB::table('batch_stocks')
                ->where('item_id', $selectedItem->id)
                ->where('qty_avb', '>', 0)
                ->where(function ($query) {
                    $query->whereNull('date_exp')
                        ->orWhereDate('date_exp', '>=', now()->toDateString());
                })
                ->sum('qty_avb');

            if ((float) $data['quantity'] > (float) $availableStock) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantity' => [
                        'Jumlah pengajuan melebihi stok tersedia. Stok saat ini: '
                        . $availableStock . ' '
                        . ($selectedItem->unit?->name ?? ''),
                    ],
                ]);
            }

            // Snapshot kategori dan satuan dari master Logistik.
            $data['item_name'] = $selectedItem->name;
            $data['unit'] = $selectedItem->unit?->name ?? $data['unit'];
        }

        // Baca metadata foto yang dikirim bersama multipart/form-data.
        $photoMetadata = [];

        if (!empty($data['photo_metadata'])) {
            $decoded = json_decode($data['photo_metadata'], true);

            if (!is_array($decoded)) {
                return response()->json([
                    'message' => 'Format metadata foto tidak valid.',
                ], 422);
            }

            $photoMetadata = $decoded;
        }

        $attachments = [];
        $storedPaths = [];

        try {
            // Simpan foto ke storage publik.
            foreach ($request->file('photos', []) as $index => $photo) {
                $path = $photo->store(
                    'trc/resource-requests',
                    'public'
                );

                $storedPaths[] = $path;
                $metadata = $photoMetadata[$index] ?? [];

                $attachments[] = [
                    'path' => $path,
                    'url' => Storage::disk('public')->url($path),
                    'file_name' => $photo->getClientOriginalName(),
                    'caption' => $metadata['caption'] ?? '',
                    'at' => $metadata['at'] ?? null,
                    'location' => $metadata['location'] ?? null,
                ];
            }

            // Simpan pengajuan ke database.
            $resourceRequest = DB::transaction(function () use (
                $assignment,
                $user,
                $data,
                $attachments
            ) {
                $requestNumber = 'TRC-REQ-'
                    . now()->format('YmdHis')
                    . '-'
                    . random_int(100, 999);

                return \App\Models\TrcResourceRequest::create([
                    'assignment_id' => $assignment->id,
                    'requested_by' => $user->id,
                    'request_number' => $requestNumber,
                    'purpose' => $data['purpose'],
                    'status' => 'submitted',
                    'category' => $data['category'],
                    'item_name' => $data['item_name'],
                    'item_id' => $data['item_id'] ?? null,
                    'quantity' => $data['quantity'],
                    'unit' => $data['unit'],
                    'priority' => $data['priority'],
                    'location' => $data['location'] ?? null,
                    'needed_at' => $data['needed_at'] ?? null,
                    'note' => $data['note'] ?? null,
                    'attachments' => $attachments,
                    'status_logs' => [
                        [
                            'status' => 'submitted',
                            'at' => now()->toISOString(),
                            'by' => $user->name,
                            'note' => 'Pengajuan kebutuhan dikirim oleh anggota TRC.',
                        ],
                    ],
                ]);
            });

            $resourceRequest->load([
                'requestedBy:id,name,role',
                'item:id,item_code,name,category_id,unit_id',
                'item.category:id,name',
                'item.unit:id,name',
            ]);

            return response()->json([
                'message' => 'Pengajuan kebutuhan berhasil dikirim.',
                'data' => $resourceRequest,
            ], 201);
        } catch (\Throwable $e) {
            // Hapus foto jika penyimpanan database gagal.
            if (!empty($storedPaths)) {
                Storage::disk('public')->delete($storedPaths);
            }

            throw $e;
        }
    }

    /**
     * POST /api/v1/trc/assignments/{id}/final-report
     * Menyimpan atau mengirim laporan akhir anggota TRC.
     */
    public function storeFinalReport(Request $request, $id)
    {
        $user = $this->checkTrcAccess($request);

        $assignment = TrcAssignment::query()
            ->whereKey($id)
            ->firstOrFail();

        abort_unless(
            $assignment->members()
                ->where('user_id', $user->id)
                ->exists(),
            403,
            'Kamu bukan anggota dari penugasan ini.'
        );

        $data = $request->validate([
            'summary' => ['required', 'string'],
            'final_condition' => ['nullable', 'string'],
            'handling_result' => ['nullable', 'string'],
            'remaining_impact' => ['nullable', 'string'],
            'recommendation' => ['nullable', 'string'],
            'handover_note' => ['nullable', 'string'],
            'handover' => ['required', 'boolean'],
            'checklist' => ['required', 'string'],
            'report_data' => ['required', 'string'],
            'photo_metadata' => ['nullable', 'string'],
            'photos' => ['nullable', 'array'],
            'photos.*' => [
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
        ]);

        $checklist = json_decode($data['checklist'], true);
        $reportData = json_decode($data['report_data'], true);
        $photoMetadata = json_decode(
            $data['photo_metadata'] ?? '[]',
            true
        );

        if (
            !is_array($checklist) ||
            !is_array($reportData) ||
            !is_array($photoMetadata)
        ) {
            return response()->json([
                'message' => 'Format data laporan atau checklist tidak valid.',
            ], 422);
        }

        if (count($checklist) !== 5) {
            return response()->json([
                'message' => 'Checklist laporan akhir harus berisi 5 item.',
            ], 422);
        }

        foreach ($checklist as $value) {
            if (!in_array($value, ['ya', 'belum', 'tr'], true)) {
                return response()->json([
                    'message' => 'Pilihan checklist tidak valid.',
                ], 422);
            }
        }

        if (in_array('belum', array_slice($checklist, 1, 3), true)) {
            return response()->json([
                'message' => 'Checklist harus diselesaikan atau ditandai tidak relevan.',
            ], 422);
        }

        if (
            $checklist[0] === 'belum' &&
            empty(trim($data['handover_note'] ?? ''))
        ) {
            return response()->json([
                'message' => 'Catatan serah terima wajib diisi jika penanganan belum selesai.',
            ], 422);
        }

        $existingReport = \App\Models\TrcFinalReport::query()
            ->where('assignment_id', $assignment->id)
            ->first();
        // Batasi pengiriman revisi laporan akhir hanya satu kali.
        if (
            $existingReport &&
            $existingReport->status === 'revision' &&
            (int) $existingReport->revision >= 1
        ) {
            return response()->json([
                'message' => 'Anda hanya bisa melakukan satu kali perbaikan untuk final laporan ini',
            ], 422);
        }

        if (
            $existingReport &&
            !in_array($existingReport->status, ['draft', 'revision'], true)
        ) {
            return response()->json([
                'message' => 'Laporan sudah dikirim dan sedang menunggu proses verifikasi.',
            ], 409);
        }

        $attachments = $existingReport?->attachments ?? [];
        $storedPaths = [];

        try {
            foreach ($request->file('photos', []) as $index => $photo) {
                $path = $photo->store(
                    'trc/final-reports',
                    'public'
                );

                $storedPaths[] = $path;
                $metadata = $photoMetadata[$index] ?? [];

                $attachments[] = [
                    'path' => $path,
                    'url' => Storage::disk('public')->url($path),
                    'file_name' => $photo->getClientOriginalName(),
                    'caption' => $metadata['caption'] ?? '',
                    'at' => $metadata['at'] ?? null,
                    'location' => $metadata['location'] ?? null,
                ];
            }

            $finalReport = DB::transaction(function () use (
                $assignment,
                $user,
                $data,
                $checklist,
                $reportData,
                $attachments,
                $existingReport
            ) {
                $revision = $existingReport
                    ? (int) $existingReport->revision
                        + ($existingReport->status === 'revision' ? 1 : 0)
                    : 0;

                $attributes = [
                    'created_by' => $existingReport
                        ? $existingReport->created_by
                        : $user->id,
                    'summary' => $data['summary'],
                    'final_condition' => $data['final_condition'] ?? null,
                    'handling_result' => $data['handling_result'] ?? null,
                    'remaining_impact' => $data['remaining_impact'] ?? null,
                    'recommendation' => $data['recommendation'] ?? null,
                    'handover_note' => $data['handover_note'] ?? null,
                    'status' => 'submitted',
                    'submitted_at' => now(),
                    'reviewed_by' => null,
                    'reviewed_at' => null,
                    'review_note' => null,
                    'report_data' => $reportData,
                    'checklist' => $checklist,
                    'attachments' => $attachments,
                    'handover' => (bool) $data['handover'],
                    'revision' => $revision,
                ];

                if ($existingReport) {
                    $existingReport->update($attributes);
                    $finalReport = $existingReport->fresh();
                } else {
                    $finalReport = \App\Models\TrcFinalReport::create([
                        'assignment_id' => $assignment->id,
                        ...$attributes,
                    ]);
                }

                $assignment->update([
                    'final_report_submitted_at' => now(),
                ]);

                return $finalReport;
                
            });


            return response()->json([
                'message' => 'Laporan akhir berhasil dikirim dan menunggu verifikasi.',
                'data' => $finalReport,
            ], 201);
        } catch (\Throwable $e) {
            if (!empty($storedPaths)) {
                Storage::disk('public')->delete($storedPaths);
            }

            throw $e;
        }
    }
    public function confirmResourceReceipt(
        Request $request,
        $assignmentId,
        $requestId
    ) {
        $user = $this->checkTrcAccess($request);

        // Pastikan petugas merupakan anggota penugasan tersebut.
        $assignment = $this->assignmentQuery($user)
            ->whereKey($assignmentId)
            ->firstOrFail();

        $validated = $request->validate([
            'received_quantity' => [
                'required',
                'integer',
                'min:1',
            ],
            'receipt_note' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ]);

        $resourceRequest = DB::transaction(function () use (
            $validated,
            $assignment,
            $user,
            $requestId
        ) {
            $resourceRequest = \App\Models\TrcResourceRequest::query()
                ->where('assignment_id', $assignment->id)
                ->whereKey($requestId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($resourceRequest->status !== 'distributed') {
                abort(
                    422,
                    'Barang hanya dapat dikonfirmasi setelah didistribusikan.'
                );
            }

            $receivedQuantity = (float) $validated['received_quantity'];
            $distributedQuantity = (float) $resourceRequest->prepared_quantity;

            if ($receivedQuantity > $distributedQuantity) {
                throw ValidationException::withMessages([
                    'received_quantity' => [
                        'Jumlah diterima tidak boleh melebihi jumlah barang yang didistribusikan, yaitu '
                            . $distributedQuantity . '.',
                    ],
                ]);
            }

            $resourceRequest->received_quantity = $receivedQuantity;
            $resourceRequest->received_at = now();
            $resourceRequest->receipt_note = $validated['receipt_note'] ?? null;
            $resourceRequest->status = 'received';

            $logs = $resourceRequest->status_logs ?? [];

            $logs[] = [
                'status' => 'received',
                'note' => $validated['receipt_note'] ?? 'Barang telah diterima oleh tim TRC.',
                'changed_by' => $user->id,
                'changed_at' => now()->toDateTimeString(),
            ];

            $resourceRequest->status_logs = $logs;
            $resourceRequest->save();

            return $resourceRequest->load([
                'requestedBy:id,name,role',
                'reviewedBy:id,name,role',
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Penerimaan barang berhasil dikonfirmasi.',
            'data' => $resourceRequest,
        ]);
    }


}

