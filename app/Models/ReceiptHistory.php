<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceiptHistory extends Model
{
    use HasFactory;

    protected $table = 'receipt_histories';

    protected $fillable = [
        'rec_number',
        'date',
        'source_id',
        'storage_id',
        'user_id',
        'desc',
        'photo',
        'document',
        'status',
        'submitted_at',
        'reviewed_by',
        'reviewed_at',
        'rejection_reason',
    ];

    protected $casts = [
        'date' => 'date',
        'submitted_at' => 'datetime',
        'reviewed_at' => 'datetime',
    ];

    public function source()
    {
        return $this->belongsTo(Source::class, 'source_id');
    }

    public function storage()
    {
        return $this->belongsTo(Storage::class, 'storage_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function details()
    {
        return $this->hasMany(
            ReceiptHistoryDetail::class,
            'receipt_id'
        );
    }
}
