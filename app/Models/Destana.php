<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destana extends Model
{
    use HasFactory;

    // Sesuaikan dengan nama tabel di database Anda (misal: destanas atau tabel_destana)
    protected $table = 'destanas';

    // Kolom yang diizinkan untuk diisi dari form
    protected $fillable = [
        'village_id',
        'leader_name',
        'phone_number',
        'status',
        'file_sk',
    ];

    // Relasi ke tabel desa agar $item->village->name berfungsi di index.blade.php
    public function village()
    {
        // Pastikan model 'Village' sudah ada, ubah ke 'Desa' jika Anda menggunakan bahasa Indonesia
        return $this->belongsTo(Village::class, 'village_id');
    }
}
