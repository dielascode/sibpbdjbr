<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TrcAssignment extends Model
{
    protected $table = 'trc_assignments';

    protected $fillable = [
        'assignment_number',
        'incident_report_id',
        'assigned_by',
        'priority',
        'instructions',
        'status',
        'assigned_at',
        'accepted_at',
        'departed_at',
        'arrived_at',
        'handling_started_at',
        'final_report_submitted_at',
        'verified_at',
        'verified_by',
        'verification_note',
        'completion_note',
    ];

    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
            'accepted_at' => 'datetime',
            'departed_at' => 'datetime',
            'arrived_at' => 'datetime',
            'handling_started_at' => 'datetime',
            'final_report_submitted_at' => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function incidentReport(): BelongsTo
    {
        return $this->belongsTo(IncidentReport::class);
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function members(): HasMany
    {
        return $this->hasMany(TrcAssignmentMember::class, 'assignment_id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(TrcAssignmentStatusHistory::class, 'assignment_id');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(TrcAssessment::class, 'assignment_id');
    }

    public function situationReports(): HasMany
    {
        return $this->hasMany(TrcSituationReport::class, 'assignment_id');
    }

    public function resourceRequests(): HasMany
    {
        return $this->hasMany(TrcResourceRequest::class, 'assignment_id');
    }

    public function finalReport(): HasOne
    {
        return $this->hasOne(TrcFinalReport::class, 'assignment_id');
    }
}
