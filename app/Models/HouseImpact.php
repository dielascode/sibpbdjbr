<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HouseImpact extends Model
{
    use HasFactory;

    protected $table = 'house_impacts';

    protected $fillable = ['incident_reports_id', 'light_damaged', 'medium_damaged', 'heavy_damaged', 'desc'];

    public function incidentReport()
    {
        return $this->belongsTo(
            IncidentReport::class,
            'incident_reports_id'
        );
    }
}
