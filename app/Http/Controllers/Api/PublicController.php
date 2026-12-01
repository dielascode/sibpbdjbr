<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\IncidentReport;
use App\Models\News;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class PublicController extends Controller
{
    /**
     * Ringkasan beranda yang dapat diakses tanpa autentikasi.
     * Statistik menggunakan laporan yang sudah disetujui dalam 30 hari terakhir.
     */
    public function home(): JsonResponse
    {
        $startDate = Carbon::now()->subDays(29)->startOfDay()->toDateString();

        $recentReports = IncidentReport::query()
            ->where('validation_status', 'approved')
            ->whereDate('date', '>=', $startDate)
            ->whereDate('date', '<=', Carbon::now()->toDateString());

        $stats = [
            'period_days' => 30,
            'verified_reports' => (clone $recentReports)->count(),
            'affected_villages' => (clone $recentReports)
                ->whereNotNull('village_id')
                ->distinct('village_id')
                ->count('village_id'),
            // Ini menghitung laporan yang memiliki riwayat penanganan,
            // bukan mengklaim bahwa seluruhnya masih aktif ditangani.
            'reports_with_handling' => (clone $recentReports)
                ->whereHas('handlingHistories')
                ->count(),
        ];

        $latestIncident = IncidentReport::query()
            ->where('validation_status', 'approved')
            ->whereDate('date', '<=', Carbon::now()->toDateString())
            ->with(['incident:id,name', 'event:id,name', 'village:id,name', 'subdistrict:id,name', 'incidentDocs'])
            ->orderByDesc('date')
            ->orderByDesc('id')
            ->first();

        $latestNews = News::query()
            ->with([
                'category:id,name,type',
                'files:id,news_id,file',
                'user:id,name',
            ])
            ->whereHas('category', function ($query) {
                $query->where('type', 'berita');
            })
            ->latest()
            ->take(3)
            ->get()
            ->map(fn (News $news) => $this->formatNews($news));

        return response()->json([
            'success' => true,
            'message' => 'Data beranda berhasil diambil.',
            'data' => [
                'stats' => $stats,
                'latest_incident' => $latestIncident
                    ? $this->formatIncident($latestIncident)
                    : null,
                'latest_news' => $latestNews,
            ],
        ]);
    }

    /**
     * Daftar berita publik. Filter kategori dan pencarian bersifat opsional.
     */
    public function news(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')->where('type', 'berita')],
            'search' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:30'],
        ]);

        $categories = Category::query()
            ->where('type', 'berita')
            ->orderBy('name')
            ->get(['id', 'name']);

        $query = News::query()
            ->with([
                'category:id,name,type',
                'files:id,news_id,file',
                'user:id,name',
            ])
            ->whereHas('category', function ($categoryQuery) {
                $categoryQuery->where('type', 'berita');
            });

        if (!empty($validated['category_id'])) {
            $query->where('category_id', $validated['category_id']);
        }

        if (!empty($validated['search'])) {
            $search = trim($validated['search']);
            $query->where(function ($newsQuery) use ($search) {
                $newsQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('desc', 'like', "%{$search}%");
            });
        }

        $perPage = (int) ($validated['per_page'] ?? 10);
        $paginator = $query->latest()->paginate($perPage);

        return response()->json([
            'success' => true,
            'message' => 'Daftar berita berhasil diambil.',
            'data' => [
                'categories' => $categories,
                'news' => $paginator->getCollection()
                    ->map(fn (News $news) => $this->formatNews($news))
                    ->values(),
                'pagination' => [
                    'current_page' => $paginator->currentPage(),
                    'last_page' => $paginator->lastPage(),
                    'per_page' => $paginator->perPage(),
                    'total' => $paginator->total(),
                ],
            ],
        ]);
    }

    /** Detail berita publik. */
    public function showNews(int $id): JsonResponse
    {
        $news = News::query()
            ->with([
                'category:id,name,type',
                'files:id,news_id,file',
                'user:id,name',
            ])
            ->whereHas('category', function ($query) {
                $query->where('type', 'berita');
            })
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Detail berita berhasil diambil.',
            'data' => $this->formatNews($news, true),
        ]);
    }

    private function formatNews(News $news, bool $includeBody = false): array
    {
        $images = $news->files->map(function ($file) {
            return [
                'id' => $file->id,
                'url' => url('storage/' . ltrim($file->file, '/')),
            ];
        })->values();

        $formatted = [
            'id' => $news->id,
            'title' => $news->title,
            'excerpt' => $this->excerpt($news->desc, 180),
            'category_id' => $news->category_id,
            'category' => $news->category?->name,
            'created_at' => $news->created_at?->toIso8601String(),
            'date_label' => $news->created_at?->locale('id')->translatedFormat('d F Y'),
            'author' => $news->user?->name,
            'image_url' => $images->first()['url'] ?? null,
            'images' => $images,
        ];

        if ($includeBody) {
            $formatted['description'] = $news->desc;
        }

        return $formatted;
    }

    private function formatIncident(IncidentReport $report): array
    {
        $firstDocument = $report->incidentDocs->first();

        return [
            'id' => $report->id,
            'date' => $report->date,
            'date_label' => $report->date
                ? Carbon::parse($report->date)->locale('id')->translatedFormat('d F Y')
                : null,
            'event' => $report->event?->name,
            'incident_type' => $report->incident?->name,
            'village' => $report->village?->name,
            'subdistrict' => $report->subdistrict?->name,
            'description' => $report->desc,
            'latitude' => $report->latitude,
            'longitude' => $report->longitude,
            'image_url' => $firstDocument?->file_path
                ? url('storage/' . ltrim($firstDocument->file_path, '/'))
                : null,
        ];
    }

    private function excerpt(?string $text, int $limit): string
    {
        return \Illuminate\Support\Str::limit(trim(strip_tags((string) $text)), $limit);
    }
}
