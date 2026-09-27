<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\TypeOfEvent;
use App\Models\TypeOfIncident;
use App\Models\TypeOfSpot;
use App\Models\SubDistrict;
use App\Models\Village;
use App\Models\IncidentStatus;
use App\Models\HouseImpact;
use App\Models\PopulationImpact;
use App\Models\Victim;
use App\Models\InfrastructureImpact;
use App\Models\OtherImpact;
use App\Models\IncidentDoc;
use App\Models\HandlingHistory;


class IncidentReport extends Model
{
    use HasFactory;
    protected $table = 'incident_reports';
    protected $fillable = [
        'user_id',
        'date',
        'event_id',
        'incident_id',
        'spot_id',
        'subdistrict_id',
        'village_id',
        'hamlet',
        'street',
        'rt',
        'rw',
        'latitude',
        'longitude',
        'desc',
        'status_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(TypeOfEvent::class, 'event_id');
    }

    public function incident()
    {
        return $this->belongsTo(TypeOfIncident::class, 'incident_id');
    }

    public function spot()
    {
        return $this->belongsTo(TypeOfSpots::class, 'spot_id');
    }

    public function subdistrict()
    {
        return $this->belongsTo(SubDistrict::class, 'subdistrict_id');
    }

    public function village()
    {
        return $this->belongsTo(Village::class, 'village_id');
    }

    public function status()
    {
        return $this->belongsTo(IncidentStatus::class, 'status_id');
    }

    public function houseImpact()
    {
        return $this->hasOne(HouseImpact::class, 'incident_reports_id');
    }

    public function populationImpact()
    {
        return $this->hasOne(PopulationImpact::class, 'incident_reports_id');
    }

    public function victim()
    {
        return $this->hasOne(Victim::class, 'incident_reports_id');
    }

    public function infrastructureImpacts()
    {
        return $this->hasMany(InfrastructureImpact::class, 'incident_reports_id');
    }

    public function otherImpacts()
    {
        return $this->hasMany(OtherImpact::class, 'incident_reports_id');
    }

    public function incidentDocs()
    {
        return $this->hasMany(IncidentDocs::class, 'incident_reports_id');
    }

    public function handlingHistories()
    {
        return $this->hasMany(HandlingHistory::class, 'incident_reports_id');
    }
}
