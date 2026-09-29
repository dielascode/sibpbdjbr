<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseHistoryDetailBatch extends Model
{
    use HasFactory;

    protected $table = 'expense_history_detail_batches';

    protected $fillable = [
        'expense_detail_id',
        'batch_id',
        'qty',
    ];

    public function expenseDetail()
    {
        return $this->belongsTo(
            ExpenseHistoryDetail::class,
            'expense_detail_id'
        );
    }

    public function batch()
    {
        return $this->belongsTo(
            BatchStock::class,
            'batch_id'
        );
    }
}
