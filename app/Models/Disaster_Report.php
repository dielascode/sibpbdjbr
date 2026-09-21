<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disaster_Report extends Model
{
    use HasFactory;
    protected $table = 'disaster_reports';
    protected $fillable = ['user_id', 'disaster_id', 'subdistrict_id', 'village_id', 'latitude', 'longitude', 'address', 'chronology', 'date_time', 'magnitude', 'duration', 'status'];

    public function sub_district()
    {
        return $this->belongsTo(SubDistrict::class, 'subdistrict_id');
    }

    public function disaster()
    {
        return $this->belongsTo(Disaster::class, 'disaster_id');
    }

    public function village()
    {
        return $this->belongsTo(Village::class, 'village_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function report_files()
    {
        return $this->hasMany(ReportFile::class, 'report_id');
    }

    public function handlings()
    {
        return $this->hasMany(Handling::class, 'report_id');
    }
}
