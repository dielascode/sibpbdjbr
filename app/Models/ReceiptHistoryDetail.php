<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceiptHistoryDetail extends Model
{
    use HasFactory;

    protected $table = 'receipt_history_details';

    protected $fillable = [
        'receipt_id',
        'item_id',
        'qty',
        'unit_id',
        'batch_number',
        'expired_date',
    ];

    public function receipt()
    {
        return $this->belongsTo(ReceiptHistory::class, 'receipt_id');
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function batchStock()
    {
        return $this->hasOne(
            BatchStock::class,
            'receipt_detail_id'
        );
    }

    public function receiptHistory()
    {
        return $this->belongsTo(
            ReceiptHistory::class,
            'receipt_id'
        );
    }
}
