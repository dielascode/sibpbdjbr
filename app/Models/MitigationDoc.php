<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MitigationDoc extends Model
{
    protected $fillable = ['mitigation_id', 'title', 'sub', 'file', 'is_wide', 'sort_order'];

    public function mitigation()
    {
        return $this->belongsTo(Mitigation::class);
    }
}