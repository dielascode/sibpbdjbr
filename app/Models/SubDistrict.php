<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubDistrict extends Model
{
    use HasFactory;

    protected $table = 'sub_districts';

    protected $fillable = [
        'name',
        'center_latitude',
        'center_longitude',
    ];

    protected $casts = [
        'center_latitude'  => 'float',
        'center_longitude' => 'float',
    ];

    public function villages()
    {
        return $this->hasMany(Village::class, 'subdistrict_id');
    }
}