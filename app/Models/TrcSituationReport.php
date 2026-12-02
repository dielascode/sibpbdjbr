<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrcSituationReport extends Model
{
    protected $table = 'trc_situation_reports';

    protected $fillable = [
        'assignment_id',
        'created_by',
        'report_number',
        'situation',
        'impact_update',
        'handling_update',
        'obstacles',
        'latitude',
        'longitude',
        'reported_at',
        'report_data',
        'attachments',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'reported_at' => 'datetime',
            'report_data' => 'array',
            'attachments' => 'array',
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
}
