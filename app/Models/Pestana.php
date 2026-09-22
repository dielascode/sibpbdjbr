<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pestana extends Model
{
    use HasFactory;

    protected $table = 'pestanas';

    protected $fillable = [
        'subdistrict_id',
        'village_id',
        'name',
        'address',
        'contact',
        'desc',
        'status',
        'category_id',
    ];

    public function village()
    {
        return $this->belongsTo(Village::class);
    }

    public function subDistrict()
    {
        return $this->belongsTo(SubDistrict::class, 'subdistrict_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}