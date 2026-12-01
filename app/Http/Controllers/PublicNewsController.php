<?php

namespace App\Http\Controllers;

use App\Models\News;

class PublicNewsController extends Controller
{
    public function index()
    {
        $items = News::with(['category', 'files'])
            ->latestPublished()
            ->limit(12)
            ->get();

        return view('public.news sections.index', [
            'heroList' => $items->take(4)->map->toCard()->all(),
            'newsList' => $items->map->toCard()->all(),
        ]);
    }

    public function show(string $slug)
    {
        $item = News::with(['category', 'files'])
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('public.news sections.show', [
            'berita' => $item->toArticle(),
            'terkini' => News::with(['category', 'files'])
                ->latestPublished()
                ->where('id', '!=', $item->id)
                ->limit(4)
                ->get()
                ->map->toCard()
                ->all(),
        ]);
    }
}