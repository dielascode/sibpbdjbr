<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OtherImpact extends Model
{
    use HasFactory;
    protected $table= 'other_impacts';
    protected $fillable = ['incident_reports_id', 'unit', 'name', 'qty','light_damaged', 'medium_damaged', 'heavy_damaged', 'wide', 'desc'];

    public function incidentReport()
    {
        return $this->belongsTo(
            IncidentReport::class,
            'incident_reports_id'
        );
    }
}
