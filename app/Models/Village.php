<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Village extends Model
{
    use HasFactory;
    protected $table= 'villages';
    protected $fillable = ['subdistrict_id','name'];

    public function disaster_reports()
    {
        return $this->hasMany(Disaster_Report::class, 'village_id');
    }
    public function sub_district()
    {
        return $this->belongsTo(SubDistrict::class, 'subdistrict_id');
    }
}
