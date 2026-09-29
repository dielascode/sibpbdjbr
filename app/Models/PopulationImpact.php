<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PopulationImpact extends Model
{
    use HasFactory;
    protected $table= 'population_impacts';
    protected $fillable = ['incident_reports_id', 'affected_kk', 'affected_people', 'elderly', 'toddler', 'pregnant', 'risk_kk', 'evacuated_kk', 'evacuated_people', 'handled_kk', 'handled_people'];

    public function incidentReport()
    {
        return $this->belongsTo(
            IncidentReport::class,
            'incident_reports_id'
        );
    }
}
