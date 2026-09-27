<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeOfIncident extends Model
{
    use HasFactory;
    protected $table = 'type_of_incidents';
    protected $fillable = ['event_id', 'name', 'is_active'];

    protected $casts = ['is_active' => 'boolean',];

    public function events()
    {
        return $this->belongsTo(TypeOfEvent::class, 'event_id');
    }
    public function spots()
    {
        return $this->hasMany(TypeOfSpots::class, 'incident_id');
    }
}
