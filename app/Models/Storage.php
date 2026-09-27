<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Storage extends Model
{
    use HasFactory;

    // Menentukan nama tabel (opsional tapi disarankan agar lebih eksplisit)
    protected $table = 'storages';

    // Mengizinkan kolom ini untuk diisi melalui form (Mass Assignment)
    protected $fillable = [
        'name',
        'location',
        'is_active'
    ];
}