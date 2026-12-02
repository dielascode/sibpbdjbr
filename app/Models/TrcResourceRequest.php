<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Item;

class TrcResourceRequest extends Model
{
    protected $table = 'trc_resource_requests';

    protected $fillable = [
        'assignment_id',
        'requested_by',
        'request_number',
        'purpose',
        'status',
        'reviewed_by',
        'reviewed_at',
        'review_note',
        'distributed_at',
        'received_at',
        'receipt_note',
        'category',
        'item_name',
        'item_id',
        'quantity',
        'unit',
        'priority',
        'location',
        'needed_at',
        'note',
        'attachments',
        'status_logs',
        'approved_quantity',
        'prepared_quantity',
        'received_quantity',
        'follow_up',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'approved_quantity' => 'decimal:2',
            'prepared_quantity' => 'decimal:2',
            'received_quantity' => 'decimal:2',
            'needed_at' => 'datetime',
            'reviewed_at' => 'datetime',
            'distributed_at' => 'datetime',
            'received_at' => 'datetime',
            'attachments' => 'array',
            'status_logs' => 'array',
        ];
    }

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(TrcAssignment::class, 'assignment_id');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
