<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logistic extends Model
{
    use HasFactory;
    protected $table = 'logistic';
    protected $fillable = ['name', 'category_id', 'user_id', 'storage_id', 'stock', 'expired_date'];
}
