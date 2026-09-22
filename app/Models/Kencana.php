<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kencana extends Model
{
    use HasFactory;

    protected $table = 'kencanas';
    
    protected $fillable = [
        'subdistrict_id',
        'activity_name',
        'desc',
        'status'
    ];

    // Relasi ke Model SubDistrict (Opsional: digunakan saat pemanggilan relasi tabel)
    public function subdistrict()
    {
        return $this->belongsTo(SubDistrict::class);
    }
}