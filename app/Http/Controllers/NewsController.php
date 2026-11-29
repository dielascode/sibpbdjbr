<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $news = News::with(['category', 'files'])
            ->when($request->q, fn ($q, $s) => $q->where('title', 'like', "%{$s}%"))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        return view('admin.news.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        unset($data['image']);

        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['user_id'] = auth()->id();

        DB::transaction(function () use ($data, $request) {
            $news = News::create($data);
            $news->files()->forceCreate([
                'file' => $this->saveImage($request->file('image'), $data['title']),
            ]);
        });

        return redirect()->route('News.index')->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('admin.news.edit', [
            'news' => News::with('files')->findOrFail($id),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);
        $data = $this->validated($request, $news);
        unset($data['image']); // slug tidak diubah agar link tetap sama

        DB::transaction(function () use ($news, $data, $request) {
            $news->update($data);

            if ($request->hasFile('image')) {
                $path = $this->saveImage($request->file('image'), $data['title']);
                $cover = $news->files()->orderBy('id')->first();

                if ($cover) {
                    $this->deleteImage($cover->file);
                    $cover->forceFill(['file' => $path])->save();
                } else {
                    $news->files()->forceCreate(['file' => $path]);
                }
            }
        });

        return redirect()->route('News.index')->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $news = News::with('files')->findOrFail($id);

        foreach ($news->files as $f) {
            $this->deleteImage($f->file);
        }

        $news->delete(); // baris news_files ikut terhapus (cascade)

        return redirect()->route('News.index')->with('success', 'Berita berhasil dihapus.');
    }

    // ------------------------------------------------------------------

    private function validated(Request $request, ?News $news = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'min:10', 'max:150',
                'regex:/\p{L}/u',
                'regex:/^[\p{L}\p{N}\s.,:;!?()"\'’\-–\/&%]+$/u'],
            'category_id' => 'required|exists:categories,id',
            'published_at' => 'required|date',
            'status' => 'required|in:draf,terbit',
            'summary' => 'required|string|min:20|max:250',
            'desc' => 'required|string|min:50|max:10000',
            'image' => ($news ? 'nullable' : 'required').'|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], [
            'title.regex' => 'Judul harus mengandung huruf dan hanya memakai tanda baca berita yang wajar.',
            'image.required' => 'Gambar berita wajib diunggah.',
            'image.max' => 'Ukuran gambar maksimal 4 MB.',
        ], [
            'title' => 'Judul Berita',
            'category_id' => 'Kategori Berita',
            'published_at' => 'Tanggal Terbit',
            'status' => 'Status',
            'summary' => 'Ringkasan',
            'desc' => 'Isi Berita',
            'image' => 'Gambar Berita',
        ]);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 2;

        while (News::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    /** Simpan ke public/assets/berita, kembalikan path relatif dari public/. */
    private function saveImage(UploadedFile $file, string $title): string
    {
        $name = Str::slug(Str::limit($title, 50, '')).'-'.Str::lower(Str::random(6)).'.'.$file->extension();
        $file->move(public_path('assets/berita'), $name);

        return 'assets/berita/'.$name;
    }

    /** Hanya menghapus file buatan form ini; file lama dari sistem sebelumnya dibiarkan. */
    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'assets/berita/')) {
            File::delete(public_path($path));
        }
    }
}