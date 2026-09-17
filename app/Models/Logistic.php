<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Logistic extends Model
{
    use HasFactory;
    protected $table = 'logistics';
    protected $fillable = ['name', 'category_id', 'user_id', 'storage_id', 'stock', 'expired_date'];

    public function category()
    {
        return $this->belongsTo(LogCategory::class, 'category_id');
    }

    public function storage()
    {
        return $this->belongsTo(Storage::class, 'storage_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
