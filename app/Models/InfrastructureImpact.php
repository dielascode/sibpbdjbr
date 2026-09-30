<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InfrastructureImpact extends Model
{
    use HasFactory;

    protected $table = 'infrastructure_impacts';

    protected $fillable = ['incident_reports_id', 'infrastructures_id', 'qty', 'wide', 'light_damaged', 'medium_damaged', 'heavy_damaged', 'desc'];

    public function incidentReport()
    {
        return $this->belongsTo(
            IncidentReport::class,
            'incident_reports_id'
        );
    }

    public function infrastructure()
    {
        return $this->belongsTo(Infrastructure::class, 'infrastructures_id');
    }
}
