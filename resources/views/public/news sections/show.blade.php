@php
    $semuaBerita = require resource_path('views/public/news sections/data.php');
    $berita = collect($semuaBerita)->firstWhere('slug', $slug);
    abort_if(! $berita, 404);
    $lainnya = collect($semuaBerita)->where('slug', '!=', $slug)->values()->all();
@endphp

@extends('public.layout')

@section('title', $berita['judul'] . ' — BPBD Kabupaten Jember')

@section('content')
    <header class="berita-detail-hero">
        <div class="ps-container">
            <span class="ps-news-featured-cat-badge">{{ $berita['kategori'] }}</span>
            <h1>{{ $berita['judul'] }}</h1>
            <div class="meta">{{ $berita['tanggal'] }} &middot; Humas BPBD Jember</div>
        </div>
    </header>

    <div class="ps-container berita-detail-layout">
        <article class="berita-article">
            <div class="berita-article__img">
                <img src="{{ asset($berita['gambar']) }}" alt="Foto ilustrasi: {{ $berita['judul'] }}" onerror="this.onerror=null;this.style.opacity=0;">
            </div>
            <div class="berita-article__body">
                @foreach ($berita['isi'] as $paragraf)
                    <p>{{ $paragraf }}</p>
                @endforeach
                <a class="berita-back" href="/nyobak#berita">&lsaquo; Kembali ke beranda</a>
            </div>
        </article>

        <aside class="berita-side" aria-label="Berita lainnya">
            <h2>Berita lainnya</h2>
            @foreach ($lainnya as $b)
                <a class="berita-side-item" href="{{ route('berita.show', $b['slug']) }}">
                    <img src="{{ asset($b['gambar']) }}" alt="" loading="lazy" onerror="this.onerror=null;this.style.opacity=0;">
                    <div>
                        <small>{{ $b['tanggal'] }}</small>
                        <strong>{{ $b['judul'] }}</strong>
                    </div>
                </a>
            @endforeach
        </aside>
    </div>
@endsection