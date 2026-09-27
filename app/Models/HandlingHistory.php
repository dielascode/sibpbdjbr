<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HandlingHistory extends Model
{



    public function user()
    {
        return $this->belongsTo(User::class, 'users_id');
    }

    public function status()
    {
        return $this->belongsTo(IncidentStatus::class, 'status_id');
    }
}
