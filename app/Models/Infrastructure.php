<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Infrastructure extends Model
{
    use HasFactory;

    protected $table = 'infrastructures';
    protected $fillable = [
        'name',
        'category',
    ];

    /**
     * Menghitung jumlah pemakaian infrastruktur pada data dampak kejadian Pusdalops.
     */
    public function pusdalopsUsageCount(): int
    {
        return DB::table('infrastructure_impacts')
            ->where('infrastructures_id', $this->id)
            ->count();
    }
}