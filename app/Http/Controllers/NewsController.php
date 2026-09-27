<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Category;
use App\Models\NewsFile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | INDEX
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $news = News::with([
            'category',
            'user',
            'files'
        ])->get();

        return view('admin.news.index', compact('news'));
    }


    /*
    |--------------------------------------------------------------------------
    | CREATE
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $categories = Category::all();

        return view('admin.news.create', compact('categories'));
    }


    /*
    |--------------------------------------------------------------------------
    | STORE
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'desc' => 'required|string',

            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'title.required' => 'Judul berita wajib diisi.',
            'desc.required' => 'Deskripsi wajib diisi.',
            'file.file' => 'File yang diupload tidak valid.',
            'file.mimes' => 'Format file hanya JPG, JPEG, PNG, PDF, DOC, atau DOCX.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Ambil User yang sedang login
        |--------------------------------------------------------------------------
        */

        $userId = Auth::id();

        /*
        |--------------------------------------------------------------------------
        | Jika Auth::id() kosong, cari admin_logistik
        |--------------------------------------------------------------------------
        */

        if (!$userId) {

            $user = User::where('role', 'admin_logistik')->first();

            if ($user) {
                $userId = $user->id;
            }
        }


        /*
        |--------------------------------------------------------------------------
        | Jika user tidak ditemukan
        |--------------------------------------------------------------------------
        */

        if (!$userId) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    'User belum tersedia. Silakan login terlebih dahulu.'
                );
        }


        /*
        |--------------------------------------------------------------------------
        | Simpan Data Berita
        |--------------------------------------------------------------------------
        */

        $news = News::create([
            'category_id' => $request->category_id,
            'user_id' => $userId,
            'title' => $request->title,
            'desc' => $request->desc,
        ]);


        /*
        |--------------------------------------------------------------------------
        | Simpan File Berita
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('file')) {

            $file = $request->file('file');

            $path = $file->store('news', 'public');

            NewsFile::create([
                'news_id' => $news->id,
                'file' => $path,
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Redirect
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('News.index')
            ->with(
                'success',
                'Berita berhasil ditambahkan.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | EDIT
    |--------------------------------------------------------------------------
    */

    public function edit($id)
    {
        $news = News::with([
            'category',
            'files',
            'user'
        ])->findOrFail($id);

        $categories = Category::all();

        return view(
            'admin.news.edit',
            compact(
                'news',
                'categories'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | UPDATE
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'desc' => 'required|string',

            'file' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'title.required' => 'Judul berita wajib diisi.',
            'desc.required' => 'Deskripsi wajib diisi.',
            'file.file' => 'File yang diupload tidak valid.',
            'file.mimes' => 'Format file hanya JPG, JPEG, PNG, PDF, DOC, atau DOCX.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Cari Berita
        |--------------------------------------------------------------------------
        */

        $news = News::findOrFail($id);


        /*
        |--------------------------------------------------------------------------
        | Update Data Berita
        |--------------------------------------------------------------------------
        */

        $news->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'desc' => $request->desc,
        ]);


        /*
        |--------------------------------------------------------------------------
        | Tambahkan File Baru
        |
        | File lama TIDAK dihapus
        |--------------------------------------------------------------------------
        */

        if ($request->hasFile('file')) {

            $file = $request->file('file');

            $path = $file->store('news', 'public');

            NewsFile::create([
                'news_id' => $news->id,
                'file' => $path,
            ]);
        }


        /*
        |--------------------------------------------------------------------------
        | Redirect
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route('News.index')
            ->with(
                'success',
                'Berita berhasil diperbarui.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | DESTROY
    |--------------------------------------------------------------------------
    */

    public function destroy($id)
    {
        $news = News::with('files')->findOrFail($id);


        /*
        |--------------------------------------------------------------------------
        | Hapus File
        |--------------------------------------------------------------------------
        */

        foreach ($news->files as $file) {

            if (
                Storage::disk('public')
                    ->exists($file->file)
            ) {

                Storage::disk('public')
                    ->delete($file->file);
            }

            $file->delete();
        }


        /*
        |--------------------------------------------------------------------------
        | Hapus Berita
        |--------------------------------------------------------------------------
        */

        $news->delete();


        return redirect()
            ->route('News.index')
            ->with(
                'success',
                'Berita berhasil dihapus.'
            );
    }
}