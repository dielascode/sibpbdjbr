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
    ];

    protected $casts = [
        'date' => 'date',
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

    public function details()
    {
        return $this->hasMany(
            ReceiptHistoryDetail::class,
            'receipt_id'
        );
    }
}
