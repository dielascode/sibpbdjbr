<?php

namespace App\Providers;

use App\Models\HouseImpact;
use App\Models\IncidentReport;
use App\Models\PopulationImpact;
use App\Models\Victim;

class IncidentStatsService
{
    public static function ringkasan(): array
{
    $ids = IncidentReport::approved()->select('id');

    $report = new IncidentReport;

    // Nama kolom penghubung diambil dari relasi di model, bukan ditebak
    $fkPopulasi = $report->populationImpact()->getForeignKeyName();
    $fkRumah    = $report->houseImpact()->getForeignKeyName();
    $fkKorban   = $report->victim()->getForeignKeyName();

    return [
        'totalKejadian' => IncidentReport::approved()->count(),

        'kkTerdampak'   => (int) PopulationImpact::whereIn($fkPopulasi, $ids)->sum('affected_kk'),

        'rumahRusak'    => (int) HouseImpact::whereIn($fkRumah, $ids)
            ->selectRaw('COALESCE(SUM(light_damaged + medium_damaged + heavy_damaged), 0) as total')
            ->value('total'),

        'korban'        => (int) Victim::whereIn($fkKorban, $ids)
            ->selectRaw('COALESCE(SUM(wound + died + missing), 0) as total')
            ->value('total'),
    ];
}
}