@extends('public.layout')

@section('title', 'SI-BPBD Kabupaten Jember — Beranda')

@section('content')

    @include('public.sections.hero')

    @include('public.sections.institution-links')

    @include('public.sections.public-services')

    @include('public.sections.about')

    @include('public.sections.services')

    @include('public.sections.disaster-risks')

    @include('public.sections.news')

    @include('public.sections.statistics')

    @include('public.sections.faq')

@endsection