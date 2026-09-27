<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TypeOfSpots extends Model
{
    use HasFactory;
    protected $table = 'type_of_spots';
    protected $fillable = ['incident_id', 'name'];

    public function incident(): BelongsTo
    {
        return $this->belongsTo(TypeOfIncident::class, 'incident_id');
    }
}
