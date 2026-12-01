<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mitigation extends Model
{
    protected $fillable = [
        'name', 'slug', 'lead', 'photo', 'sort_order',
        'stages', 'tips_title', 'tips_poster', 'tips_groups',
    ];

    protected $casts = [
        'stages' => 'array',
        'tips_groups' => 'array',
    ];

    /** Bentuk array yang sama dengan data JSON lama ($d / $x di partial). */
    public function toGuide(): array
    {
        $groups = $this->tips_groups ?? [];
        $hasTips = $this->tips_title || count($groups);

        return [
            'slug' => $this->slug,
            'name' => $this->name,
            'lead' => $this->lead,
            'photo' => $this->photo,
            'stages' => collect($this->stages ?? [])->map(fn ($s) => [
                'tab' => $s['tab'],
                'title' => $s['title'],
                'steps' => $s['steps'] ?? [],
                'poster' => $s['poster'] ?? null,
            ])->all(),
            'tips' => $hasTips ? [
                'title' => $this->tips_title ?: 'Tips Siaga '.$this->name,
                'poster' => $this->tips_poster,
                'groups' => $groups,
            ] : null,
        ];
    }

    /** Jumlah poster (tahap + infografis tips), untuk kolom di tabel admin. */
    public function posterCount(): int
    {
        return collect($this->stages ?? [])->filter(fn ($s) => ! empty($s['poster']))->count()
            + ($this->tips_poster ? 1 : 0);
    }
}