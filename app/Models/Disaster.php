<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disaster extends Model
{
    use HasFactory;
    protected $table = 'disasters';
    protected $fillable = ['name'];

    public function disaster_reports()
    {
        return $this->hasMany(Disaster_Report::class, 'disaster_id');
    }
}
