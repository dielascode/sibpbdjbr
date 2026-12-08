@extends('public.layout')

@section('title', 'SI-BPBD Kabupaten Jember - Profil')

@section('content')
    @include('public.profil section.hero')

    <div class="ps-profile-body">
        <div class="ps-container">
            <div class="ps-profile-layout" data-ps-profile>
                @include('public.profil section.nav')

                <div class="ps-profile-content">
                    @include('public.profil section.about')
                    @include('public.profil section.history')
                    @include('public.profil section.vision-mission')
                    @include('public.profil section.dutles')
                    @include('public.profil section.structure')
                    @include('public.profil section.divisions')
                </div>
            </div>
        </div>
    </div>
@endsection