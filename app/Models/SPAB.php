<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Spab extends Model
{
    use HasFactory;

    protected $table = 'spabs'; // Sesuai dengan nama tabel di phpMyAdmin

    protected $fillable = [
        'name',
        'subdistrict_id', // Tanpa garis bawah
        'village_id',
        'institution',
        'level_education',
        'status',
        'address',
        'desc',
        'youtube_url',
        'tanggal_pelaksanaan',
        // Jumlah peserta SPAB
        'jumlah_siswa',
        'jumlah_guru',
        'jumlah_tenaga_kependidikan',
        'dokumen_spab',
    ];

    /**
     * Relasi ke model SubDistrict (Kecamatan)
     */
    public function subdistrict(): BelongsTo
    {
        return $this->belongsTo(SubDistrict::class);
    }

    /**
     * Relasi ke model Village (Desa/Kelurahan)
     */
    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }
}