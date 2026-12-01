<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrcFinalReport extends Model
{
    protected $table = 'trc_final_reports';

    protected $fillable = [
        'assignment_id',
        'created_by',
        'summary',
        'final_condition',
        'handling_result',
        'remaining_impact',
        'recommendation',
        'handover_note',
        'status',
        'submitted_at',
        'reviewed_by',
        'reviewed_at',
        'review_note',
        'report_data',
        'checklist',
        'attachments',
        'handover',
        'revision',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'report_data' => 'array',
            'checklist' => 'array',
            'attachments' => 'array',
            'handover' => 'boolean',
            'revision' => 'integer',
        ];
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(TrcAssignment::class, 'assignment_id');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
