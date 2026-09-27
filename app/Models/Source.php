<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Source extends Model
{
    use HasFactory;
    
    // Tambahkan baris ini
    protected $fillable = ['name', 'description', 'is_active']; 
}
