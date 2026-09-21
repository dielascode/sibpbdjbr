<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportFile extends Model
{
    use HasFactory;
    protected $table= 'report_files';
    protected $fillable = ['report_id', 'file'];

    public function disaster_report()
    {
        return $this->belongsTo(Disaster_Report::class, 'report_id');
    }
}
