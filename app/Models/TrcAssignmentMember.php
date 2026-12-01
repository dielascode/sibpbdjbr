<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrcAssignmentMember extends Model
{
    protected $table = 'trc_assignment_members';

    protected $fillable = [
        'assignment_id',
        'user_id',
        'member_role',
    ];

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(TrcAssignment::class, 'assignment_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
