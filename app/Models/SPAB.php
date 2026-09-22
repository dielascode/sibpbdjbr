<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Spab extends Model
{
    use HasFactory;

    protected $table = 'spabs';

    /**
     * Kolom yang dapat diisi secara massal (mass assignment).
     */
    protected $fillable = [
        'subdistrict_id',
        'village_id',
        'name',
        'address',
        'desc',
        'institution',
        'level_education',
        'status',
    ];

    /**
     * Relasi ke model Subdistrict (Kecamatan)
     */
    public function subdistrict(): BelongsTo
    {
        return $this->belongsTo(Subdistrict::class);
    }

    /**
     * Relasi ke model Village (Desa/Kelurahan)
     */
    public function village(): BelongsTo
    {
        return $this->belongsTo(Village::class);
    }
}