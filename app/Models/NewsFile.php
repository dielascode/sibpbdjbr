<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsFile extends Model
{
    use HasFactory;

    protected $table = 'news_files';

    protected $fillable = [
        'news_id',
        'file',
    ];

    public function news()
    {
        return $this->belongsTo(
            News::class,
            'news_id'
        );
    }
}