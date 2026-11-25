{{--
  Halaman Informasi Kebencanaan. Variabel dari controller/route:
    $slug  : null (Ringkasan) atau slug jenis bencana
  Data: resources/data/informasi.json (ubah di sini untuk memperbarui panduan).
--}}
@extends('public.layout')

@php
    $data = json_decode(file_get_contents(resource_path('data/informasi.json')), true);
    $dir = asset('assets/informasi');
    $assetExists = fn ($filename) => is_file(public_path("assets/informasi/{$filename}"));
    $list = $data['disasters'];
    $idx = collect($list)->search(fn ($x) => $x['slug'] === ($slug ?? null));
    $d = $idx === false ? null : $list[$idx];
    abort_if($slug !== null && $d === null, 404);
    $pad = fn ($n) => str_pad($n, 2, '0', STR_PAD_LEFT);
    $docs = [];
    if ($d) {
        foreach ($d['stages'] as $s) {
            if ($assetExists($s['poster'])) {
                $docs[] = ['src' => "$dir/{$s['poster']}", 'title' => $s['title'], 'sub' => 'Poster · '.$s['tab'], 'wide' => false];
            }
        }
        if (!empty($d['tips']) && $assetExists($d['tips']['poster'])) {
            $docs[] = ['src' => "$dir/{$d['tips']['poster']}", 'title' => $d['tips']['title'], 'sub' => 'Infografis · Tips Siaga', 'wide' => true];
        }
    }
@endphp

@section('title', ($d ? $d['name'].' — ' : '').'Informasi Kebencanaan — BPBD Kabupaten Jember')

@section('content')
<div class="inf-page" data-inf>
    <header class="inf-hero">
        @if ($assetExists('hero.jpg'))
            <img class="inf-hero__img" src="{{ $dir }}/hero.jpg" alt="">
        @endif
        <div class="inf-container inf-hero__inner">
            <span class="inf-eyebrow" data-a="1">Informasi Kebencanaan</span>
            <h1 data-a="2"><span>Kenali Risiko.</span><span>Pahami Ancaman.</span><span>Siapkan Diri.</span></h1>
            <p data-a="3">Jelajahi informasi kebencanaan, kenali berbagai potensi ancaman di Kabupaten Jember, dan pahami langkah perlindungan untuk menghadapi situasi darurat.</p>
            <div data-a="4"><a href="#inf-main" class="inf-cta">Jelajahi Panduan →</a></div>
        </div>
    </header>

    <div class="inf-body"><div class="inf-container">
        <div class="inf-bar">
            <div class="inf-bar__now"><small>Sedang dibuka</small><strong>{{ $d['name'] ?? 'Ringkasan' }}</strong></div>
            <button class="inf-bar__btn" type="button" data-inf-open aria-controls="inf-drawer">Daftar Panduan</button>
        </div>

        <div class="inf-layout">
            <aside class="inf-side-wrap"><div class="inf-side">@include('public.information section.nav', ['list' => $list, 'slug' => $slug ?? null])</div></aside>

            <main class="inf-main" id="inf-main">
                @if (!$d)
                    @include('public.information section.overview', ['list' => $list, 'dir' => $dir])
                @else
                    @include('public.information section.detail', ['d' => $d, 'idx' => $idx, 'list' => $list, 'dir' => $dir, 'docs' => $docs])
                @endif
            </main>
        </div>
    </div></div>

    <div class="inf-drawer" id="inf-drawer" aria-hidden="true">
        <div class="inf-drawer__scrim" data-inf-close></div>
        <div class="inf-drawer__panel" role="dialog" aria-label="Daftar panduan">
            <div class="inf-drawer__head"><strong>Informasi</strong><button class="inf-drawer__close" type="button" data-inf-close aria-label="Tutup menu">✕</button></div>
            @include('public.information section.nav', ['list' => $list, 'slug' => $slug ?? null])
        </div>
    </div>

    <div class="inf-lb" id="inf-lb" role="dialog" aria-modal="true" hidden>
        <div class="inf-lb__bar">
            <p class="inf-lb__title" data-lb-title></p>
            <div class="inf-actions">
                <a class="inf-btn" data-lb-dl download>Unduh</a>
                <button class="inf-btn" type="button" data-lb-close>Tutup</button>
            </div>
        </div>
        <div class="inf-lb__stage" data-lb-close><img data-lb-img alt=""></div>
    </div>
</div>
@endsection
