<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CallCenter extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'phone_number',
        'address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
