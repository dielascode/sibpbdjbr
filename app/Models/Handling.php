<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Handling extends Model
{
    use HasFactory;
    protected $table= 'handlings';
    protected $fillable = ['report_id', 'risk', 'desc_handling'];

    public function disaster_report()
    {
        return $this->belongsTo(Disaster_Report::class, 'report_id');
    }
}
