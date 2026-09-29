<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseHistoryDetail extends Model
{
    use HasFactory;

    protected $table = 'expense_history_details';

    protected $fillable = [
        'expense_id',
        'item_id',
        'package_id',
        'qty',
        'unit_id',
    ];

    public function expense()
    {
        return $this->belongsTo(
            ExpenseHistory::class,
            'expense_id'
        );
    }

    public function item()
    {
        return $this->belongsTo(
            Item::class,
            'item_id'
        );
    }

    public function package()
    {
        return $this->belongsTo(
            Package::class,
            'package_id'
        );
    }

    public function unit()
    {
        return $this->belongsTo(
            Unit::class,
            'unit_id'
        );
    }

    public function batches()
    {
        return $this->hasMany(
            ExpenseHistoryDetailBatch::class,
            'expense_detail_id'
        );
    }
}
