<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubDistrict extends Model
{
    use HasFactory;
    protected $table = 'sub_districts';
    protected $fillable = ['name'];

    public function disaster_reports()
    {
        return $this->hasMany(Disaster_Report::class, 'subdistrict_id');
    }

    public function villages()
    {
        return $this->hasMany(Village::class, 'subdistrict_id');
    }
}
