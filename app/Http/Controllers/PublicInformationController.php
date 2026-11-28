<?php

namespace App\Http\Controllers;

use App\Models\Mitigation;

class PublicInformationController extends Controller
{
    public function show(?string $slug = null)
    {
        $list = Mitigation::orderBy('sort_order')->orderBy('id')
            ->get()
            ->map->toGuide()
            ->values()
            ->all();

        return view('public.information', compact('slug', 'list'));
    }
}