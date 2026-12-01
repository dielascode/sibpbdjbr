<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrcAssessment extends Model
{
    protected $table = 'trc_assessments';

    protected $fillable = [
        'assignment_id',
        'created_by',
        'initial_condition',
        'assessment_result',
        'impact_description',
        'handling_action',
        'obstacles',
        'recommendation',
        'assessment_data',
    ];

    protected function casts(): array
    {
        return [
            'assessment_data' => 'array',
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
