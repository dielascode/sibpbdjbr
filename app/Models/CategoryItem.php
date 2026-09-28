<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryItem extends Model
{
    use HasFactory;

    protected $table = 'category_items';

    protected $fillable = [
        'name',
    ];

    /**
     * Relasi ke barang (tabel items) yang memakai kategori ini.
     */
    public function items()
    {
        return $this->hasMany(Item::class, 'category_id');
    }
}