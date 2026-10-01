<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BatchStock extends Model
{
    use HasFactory;

    protected $table = 'batch_stocks';

    protected $fillable = [
        'item_id',
        'receipt_detail_id',
        'package_detail_id',
        'batch_number',
        'date_in',
        'date_exp',
        'qty_in',
        'qty_avb',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function receiptDetail()
    {
        return $this->belongsTo(
            ReceiptHistoryDetail::class,
            'receipt_detail_id'
        );
    }

    public function packageDetail()
    {
        return $this->belongsTo(
            PackageDetail::class,
            'package_detail_id'
        );
    }

    public function expenseDetails(): BelongsToMany
    {
        return $this->belongsToMany(
            ExpenseHistoryDetail::class,
            'expense_history_detail_batches',
            'batch_id',
            'expense_detail_id'
        )->withPivot('qty');
    }

    public function hasBeenUsed(): bool
    {
        return $this->qty_avb < $this->qty_in || $this->expenseDetails()->exists();
    }
}
