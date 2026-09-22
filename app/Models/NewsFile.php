<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsFile extends Model
{
    use HasFactory;

    protected $table = 'news_file';

    protected $fillable = [
        'id_news',
        'file',
    ];

    public function news()
    {
        return $this->belongsTo(News::class, 'id_news');
    }
}