<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExpenseHistory extends Model
{
    use HasFactory;

    protected $table = 'expense_histories';

    protected $fillable = [
        'expen_number',
        'date',
        'incident_reports_id',
        'user_id',
        'recipient',
        'desc',
        'photo',
        'document',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    public function incidentReport()
    {
        return $this->belongsTo(
            IncidentReport::class,
            'incident_reports_id'
        );
    }

    public function user()
    {
        return $this->belongsTo(
            User::class,
            'user_id'
        );
    }

        public function getAddressAttribute(): ?string
    {
        return $this->incidentReport?->full_address;
    }

    public function details()
    {
        return $this->hasMany(
            ExpenseHistoryDetail::class,
            'expense_id'
        );
    }
}
