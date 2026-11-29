<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategoryItem extends Model
{
    use HasFactory;

    protected $table = 'category_items';

    protected $fillable = [
        'name',
    ];

    /**
     * Relasi ke data barang (tabel items) yang menggunakan kategori ini.
     */
    public function items(): HasMany
    {
        return $this->hasMany(Item::class, 'category_id');
    }
}
