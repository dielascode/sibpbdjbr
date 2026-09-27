<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InfrastructureImpact extends Model
{



    public function infrastructure()
    {
        return $this->belongsTo(Infrastructure::class, 'infrastructures_id');
    }
}
