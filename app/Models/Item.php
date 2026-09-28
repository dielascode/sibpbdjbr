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
     * Isi kode barang otomatis saat data baru dibuat.
     */
    protected static function booted(): void
    {
        static::creating(function (Item $item) {
            if (empty($item->item_code)) {
                $item->item_code = static::generateItemCode();
            }
        });
    }

    /**
     * Buat kode barang: awalan BR + 6 digit angka acak, dicek agar tidak ada yang sama.
     */
    public static function generateItemCode(): string
    {
        do {
            $code = 'BR' . str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        } while (static::where('item_code', $code)->exists());

        return $code;
    }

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