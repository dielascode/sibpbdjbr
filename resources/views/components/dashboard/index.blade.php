@extends('layouts.app')

@section('content')

<div class="grid grid-cols-12 gap-4 md:gap-6">

    {{-- Statistik Ringkas --}}
    <div class="col-span-12">
        <x-dashboard.dashboard-metrics />
    </div>

    {{-- Grafik Kejadian --}}
    <div class="col-span-12 xl:col-span-7">
        <x-dashboard.disaster-chart />
    </div>

    {{-- Status Logistik --}}
    <div class="col-span-12 xl:col-span-5">
        <x-dashboard.logistics-status />
    </div>

    {{-- Statistik Kejadian --}}
    <div class="col-span-12">
        <x-dashboard.disaster-statistics />
    </div>

    {{-- Kejadian Terkini --}}
    <div class="col-span-12">
        <x-dashboard.recent-disasters />
    </div>

</div>

@endsection
