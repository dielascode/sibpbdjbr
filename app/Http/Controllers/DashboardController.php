<?php

use App\Models\IncidentReport;
use App\Models\Victim;
use App\Models\InfrastructureImpact;
use App\Models\Storage;

return view('pages.dashboard.ecommerce', [
    'title'           => 'Dashboard',
    'totalIncidents'  => IncidentReport::count(),
    'totalVictims'    => Victim::count(),
    'totalFood'       => Storage::count(),
    'RumahTerdampak'  => InfrastructureImpact::count(),
    'recentIncidents' => IncidentReport::latest()->take(5)->get(),
]);
