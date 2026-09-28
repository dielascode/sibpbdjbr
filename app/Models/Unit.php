<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    use HasFactory;

    protected $table = 'units';

    protected $fillable = [
        'name',
    ];

    /**
     * Relasi ke barang (tabel items) yang memakai satuan ini.
     */
    public function items()
    {
        return $this->hasMany(Item::class, 'unit_id');
    }
}