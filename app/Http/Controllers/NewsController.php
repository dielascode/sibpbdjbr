<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\News;
use App\Models\NewsFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = News::with(['category', 'user', 'files']);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhereHas('category', function ($category) use ($search) {
                        $category->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        $news = $query->latest()->get();

        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.news.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'id_category' => 'required|exists:categories,id',
            'description' => 'required|string',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        $news = News::create([
            'title' => $request->title,
            'id_category' => $request->id_category,
            'user_id' => Auth::id(),
            'description' => $request->description,
        ]);

        // Upload file berita jika ada
        if ($request->hasFile('file')) {

            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();

            $file->storeAs('news', $fileName, 'public');

            NewsFile::create([
                'id_news' => $news->id,
                'file' => $fileName,
            ]);
        }

        return redirect()
            ->route('news.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $news = News::with('files')->findOrFail($id);

        $categories = Category::all();

        return view('admin.news.edit', compact(
            'news',
            'categories'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'id_category' => 'required|exists:category,id',
            'description' => 'required|string',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        $news = News::findOrFail($id);

        $news->update([
            'title' => $request->title,
            'id_category' => $request->id_category,
            'description' => $request->description,
        ]);

        // Jika ada file baru
        if ($request->hasFile('file')) {

            // Hapus file lama
            foreach ($news->files as $oldFile) {

                if ($oldFile->file) {
                    Storage::disk('public')->delete(
                        'news/' . $oldFile->file
                    );
                }

                $oldFile->delete();
            }

            // Simpan file baru
            $file = $request->file('file');
            $fileName = time() . '_' . $file->getClientOriginalName();

            $file->storeAs('news', $fileName, 'public');

            NewsFile::create([
                'id_news' => $news->id,
                'file' => $fileName,
            ]);
        }

        return redirect()
            ->route('news.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $news = News::with('files')->findOrFail($id);

        // Hapus file berita
        foreach ($news->files as $newsFile) {

            if ($newsFile->file) {
                Storage::disk('public')->delete(
                    'news/' . $newsFile->file
                );
            }

            $newsFile->delete();
        }

        $news->delete();

        return redirect()
            ->route('news.index')
            ->with('success', 'Berita berhasil dihapus.');
    }
}