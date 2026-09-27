<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $table = 'items';

    protected $fillable = [
        'item_code',
        'category_id',
        'unit_id',
        'name',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke kategori barang (tabel category_items).
     * Sesuaikan nama model CategoryItem jika model yang sudah ada
     * di project Anda memakai nama lain.
     */
    public function category()
    {
        return $this->belongsTo(CategoryItem::class, 'category_id');
    }

    /**
     * Relasi ke satuan barang (tabel units).
     * Sesuaikan nama model Unit jika model yang sudah ada
     * di project Anda memakai nama lain.
     */
    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }
}