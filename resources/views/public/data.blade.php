@extends('public.layout')

@section('title', 'Data — Pusat Data Meteorologi dan Geofisika — BPBD Kabupaten Jember')

@section('content')
@php
    // Konfigurasi (lihat README). Kode adm4 TIDAK dihardcode di sini.
    $dtCfg = [
        'mode'    => config('public.data_mode', 'simulation'),   // 'simulation' | 'api'
        'regions' => config('public.regions', []),               // [['name'=>'Kecamatan','desa'=>[['name'=>'Desa','adm4'=>'...']]]]
        'api'     => [
            'forecast'   => url('/api/v1/public/weather/forecast'),
            'alerts'     => url('/api/v1/public/weather/alerts'),
            'quakeLatest'=> url('/api/v1/public/earthquakes/latest'),
            'quakeM5'    => url('/api/v1/public/earthquakes/m5'),
            'quakeFelt'  => url('/api/v1/public/earthquakes/felt'),
        ],
    ];
@endphp
<div class="dt-page" data-dt data-config='@json($dtCfg)'>
    @include('public.data section.hero')

    <nav class="dt-nav" aria-label="Bagian halaman Data">
        <div class="dt-container dt-nav__in">
            <a href="#prakiraan-cuaca" aria-current="true"><i>01</i>Prakiraan Cuaca</a>
            <a href="#peringatan-dini"><i>02</i>Peringatan Dini</a>
            <a href="#gempabumi"><i>03</i>Gempabumi</a>
            <a href="#sumber-data"><i>04</i>Sumber Data</a>
        </div>
    </nav>

    <div class="dt-container dt-body">
        @include('public.data section.forecast')
        @include('public.data section.alerts')
        @include('public.data section.seismic')
        @include('public.data section.sources')
    </div>
</div>
@endsection
