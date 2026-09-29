<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Victim extends Model
{
    use HasFactory;
    protected $table= 'victims';
    protected $fillable = ['incident_reports_id', 'wound', 'died', 'missing'];

    public function incidentReport()
    {
        return $this->belongsTo(
            IncidentReport::class,
            'incident_reports_id'
        );
    }
}
