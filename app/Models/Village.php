<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Village extends Model
{
    use HasFactory;

    protected $table = 'villages';

    protected $fillable = [
        'subdistrict_id',
        'name',
        'center_latitude',
        'center_longitude',
    ];

    protected $casts = [
        'center_latitude'  => 'float',
        'center_longitude' => 'float',
    ];

    public function sub_district()
    {
        return $this->belongsTo(SubDistrict::class, 'subdistrict_id');
    }
}