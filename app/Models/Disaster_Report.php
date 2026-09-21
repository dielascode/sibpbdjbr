<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disaster_Report extends Model
{
    use HasFactory;
    protected $table= 'disaster_reports';
    protected $fillable = ['user_id', 'disaster_id', 'subdistrict_id', 'village_id', 'latitude', 'longitude', 'address', 'chronology', 'date_time', 'magnitude', 'duration', 'status'];
}
