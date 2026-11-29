<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $table = 'news';

    protected $fillable = [
        'user_id', 'category_id', 'title', 'desc',
        'slug', 'summary', 'published_at', 'status',
    ];

    protected $casts = ['published_at' => 'date'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function files()
    {
        return $this->hasMany(NewsFile::class, 'news_id');
    }

    /** Gambar cover = file pertama berita. */
    public function cover(): ?string
    {
        return $this->files->sortBy('id')->first()?->file;
    }

    public function scopePublished($q)
    {
        return $q->where('status', 'terbit')->whereDate('published_at', '<=', now());
    }

    public function scopeLatestPublished($q)
    {
        return $q->published()->orderByDesc('published_at')->orderByDesc('id');
    }

    /** Kontrak array yang sama dengan data.php lama (hero, kartu, sidebar). */
    public function toCard(): array
    {
        $date = $this->published_at ?? $this->created_at;

        return [
            'judul' => $this->title,
            'slug' => $this->slug,
            'kategori' => $this->category?->name ?? 'Umum',
            'tanggal' => $date->locale('id')->translatedFormat('d F Y'),
            'gambar' => $this->cover() ?? '',
            'ringkasan' => $this->summary,
            'url' => route('berita.show', $this->slug),
        ];
    }

    /** Halaman baca: isi (kolom desc) dipecah per paragraf. */
    public function toArticle(): array
    {
        $paragraf = collect(preg_split('/\R{2,}/', trim($this->desc)))
            ->map(fn ($p) => trim($p))
            ->filter()
            ->values()
            ->all();

        return $this->toCard() + ['isi' => $paragraf];
    }
}