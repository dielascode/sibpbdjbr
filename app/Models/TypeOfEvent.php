<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TypeOfEvent extends Model
{
    use HasFactory;
    protected $table = 'type_of_events';
    protected $fillable = [
        'name',
    ];

    public function incidents()
    {
        return $this->hasMany(TypeOfIncident::class, 'event_id');
    }
}