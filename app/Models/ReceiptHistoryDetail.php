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

    /**
     * Generate nomor batch otomatis dengan format BCH-YYYYMMDD-XXX
     * dan memastikan unik di tabel receipt_history_details serta batch_stocks.
     */
    public static function generateBatchNumber(): string
    {
        $prefix = 'BCH-' . now()->format('Ymd') . '-';

        $lastDetailBatch = self::where('batch_number', 'like', $prefix . '%')
            ->orderByDesc('batch_number')
            ->value('batch_number');

        $lastStockBatch = BatchStock::where('batch_number', 'like', $prefix . '%')
            ->orderByDesc('batch_number')
            ->value('batch_number');

        $lastDetailSeq = $lastDetailBatch ? (int) substr($lastDetailBatch, -3) : 0;
        $lastStockSeq = $lastStockBatch ? (int) substr($lastStockBatch, -3) : 0;

        $nextSeq = max($lastDetailSeq, $lastStockSeq) + 1;

        do {
            $batchNumber = $prefix . str_pad((string) $nextSeq, 3, '0', STR_PAD_LEFT);
            $existsInDetail = self::where('batch_number', $batchNumber)->exists();
            $existsInStock = BatchStock::where('batch_number', $batchNumber)->exists();
            $nextSeq++;
        } while ($existsInDetail || $existsInStock);

        return $batchNumber;
    }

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