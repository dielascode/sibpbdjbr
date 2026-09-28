<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Category;
use App\Models\NewsFile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with([
            'category',
            'user',
            'files'
        ])->get();

        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('admin.news.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'category_id' => [
                    'required',
                    'exists:categories,id',
                ],

                /*
                |--------------------------------------------------------------------------
                | VALIDASI JUDUL
                |--------------------------------------------------------------------------
                */
                'title' => [
                    'required',
                    'string',
                    'min:10',
                    'max:150',

                    // Harus mengandung huruf
                    'regex:/\p{L}/u',

                    // Hanya karakter yang diperbolehkan
                    'regex:/^[\p{L}\p{N}\s.,:;!?\'"()\-\/%]+$/u',

                    // Tidak boleh HTML
                    'not_regex:/<[^>]*>/',

                    // Tidak boleh URL
                    'not_regex:/https?:\/\/|www\./i',

                    // Tidak boleh tanda baca berulang
                    'not_regex:/([!?.,:;])\1{2,}/',

                    // Tidak boleh simbol khusus berulang
                    'not_regex:/[_@#$^&*+=|~`{}\[\]\\\\]{2,}/',
                ],

                /*
                |--------------------------------------------------------------------------
                | VALIDASI DESKRIPSI
                |--------------------------------------------------------------------------
                */
                'desc' => [
                    'required',
                    'string',
                    'min:20',
                    'max:5000',

                    // Harus mengandung huruf
                    'regex:/\p{L}/u',

                    // Tidak boleh HTML
                    'not_regex:/<[^>]*>/',

                    // Tidak boleh URL
                    'not_regex:/https?:\/\/|www\./i',

                    // Tidak boleh tanda baca berulang
                    'not_regex:/([!?.,:;])\1{2,}/',

                    // Tidak boleh simbol khusus berulang
                    'not_regex:/[_@#$^&*+=|~`{}\[\]\\\\]{2,}/',
                ],

                /*
                |--------------------------------------------------------------------------
                | VALIDASI FILE GAMBAR
                |--------------------------------------------------------------------------
                */
                'file' => [
                    'nullable',
                    'file',

                    // Format gambar
                    'mimes:jpg,jpeg,png,webp,gif,bmp',

                    // Maksimal 20 MB
                    'max:20480',
                ],
            ],

            /*
            |--------------------------------------------------------------------------
            | PESAN VALIDASI
            |--------------------------------------------------------------------------
            */
            [
                'category_id.required' =>
                    'Kategori berita wajib dipilih.',

                'category_id.exists' =>
                    'Kategori berita tidak valid.',

                'title.required' =>
                    'Judul berita wajib diisi.',

                'title.min' =>
                    'Judul berita minimal 10 karakter.',

                'title.max' =>
                    'Judul berita maksimal 150 karakter.',

                'title.regex' =>
                    'Judul berita hanya boleh menggunakan huruf, angka, spasi, dan tanda baca yang sesuai.',

                'title.not_regex' =>
                    'Judul berita mengandung format atau simbol yang tidak diperbolehkan.',

                'desc.required' =>
                    'Deskripsi berita wajib diisi.',

                'desc.min' =>
                    'Deskripsi berita minimal 20 karakter.',

                'desc.max' =>
                    'Deskripsi berita maksimal 5.000 karakter.',

                'desc.regex' =>
                    'Deskripsi berita harus berisi tulisan yang valid.',

                'desc.not_regex' =>
                    'Deskripsi berita mengandung format, URL, atau simbol yang tidak diperbolehkan.',

                'file.file' =>
                    'File berita tidak valid.',

                'file.mimes' =>
                    'File berita harus berupa JPG, JPEG, PNG, WEBP, GIF, atau BMP.',

                'file.max' =>
                    'Ukuran gambar maksimal 20 MB.',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        /*
        |--------------------------------------------------------------------------
        | USER ADMIN PUSDALOP
        |--------------------------------------------------------------------------
        */
        $user = User::where(
            'role',
            'admin_pusdalop'
        )->first();

        if (!$user) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'User admin Pusdalop belum tersedia.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN BERITA
        |--------------------------------------------------------------------------
        */
        $news = News::create([
            'category_id' => $request->category_id,
            'user_id' => $user->id,
            'title' => $request->title,
            'desc' => $request->desc,
        ]);

        /*
        |--------------------------------------------------------------------------
        | SIMPAN GAMBAR
        |--------------------------------------------------------------------------
        */
        if ($request->hasFile('file')) {

            $file = $request->file('file');

            $path = $file->store(
                'news',
                'public'
            );

            NewsFile::create([
                'news_id' => $news->id,
                'file' => $path,
            ]);
        }

        return redirect()
            ->route('News.index')
            ->with(
                'success',
                'Berita berhasil ditambahkan.'
            );
    }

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

    public function update(Request $request, $id)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'category_id' => [
                    'required',
                    'exists:categories,id',
                ],

                /*
                |--------------------------------------------------------------------------
                | VALIDASI JUDUL
                |--------------------------------------------------------------------------
                */
                'title' => [
                    'required',
                    'string',
                    'min:10',
                    'max:150',
                    'regex:/\p{L}/u',
                    'regex:/^[\p{L}\p{N}\s.,:;!?\'"()\-\/%]+$/u',
                    'not_regex:/<[^>]*>/',
                    'not_regex:/https?:\/\/|www\./i',
                    'not_regex:/([!?.,:;])\1{2,}/',
                    'not_regex:/[_@#$^&*+=|~`{}\[\]\\\\]{2,}/',
                ],

                /*
                |--------------------------------------------------------------------------
                | VALIDASI DESKRIPSI
                |--------------------------------------------------------------------------
                */
                'desc' => [
                    'required',
                    'string',
                    'min:20',
                    'max:5000',
                    'regex:/\p{L}/u',
                    'not_regex:/<[^>]*>/',
                    'not_regex:/https?:\/\/|www\./i',
                    'not_regex:/([!?.,:;])\1{2,}/',
                    'not_regex:/[_@#$^&*+=|~`{}\[\]\\\\]{2,}/',
                ],

                /*
                |--------------------------------------------------------------------------
                | VALIDASI FILE
                |--------------------------------------------------------------------------
                */
                'file' => [
                    'nullable',
                    'file',
                    'mimes:jpg,jpeg,png,webp,gif,bmp',
                    'max:20480',
                ],
            ],

            [
                'category_id.required' =>
                    'Kategori berita wajib dipilih.',

                'category_id.exists' =>
                    'Kategori berita tidak valid.',

                'title.required' =>
                    'Judul berita wajib diisi.',

                'title.min' =>
                    'Judul berita minimal 10 karakter.',

                'title.max' =>
                    'Judul berita maksimal 150 karakter.',

                'title.regex' =>
                    'Judul berita hanya boleh menggunakan huruf, angka, spasi, dan tanda baca yang sesuai.',

                'title.not_regex' =>
                    'Judul berita mengandung format atau simbol yang tidak diperbolehkan.',

                'desc.required' =>
                    'Deskripsi berita wajib diisi.',

                'desc.min' =>
                    'Deskripsi berita minimal 20 karakter.',

                'desc.max' =>
                    'Deskripsi berita maksimal 5.000 karakter.',

                'desc.regex' =>
                    'Deskripsi berita harus berisi tulisan yang valid.',

                'desc.not_regex' =>
                    'Deskripsi berita mengandung format, URL, atau simbol yang tidak diperbolehkan.',

                'file.file' =>
                    'File berita tidak valid.',

                'file.mimes' =>
                    'File berita harus berupa JPG, JPEG, PNG, WEBP, GIF, atau BMP.',

                'file.max' =>
                    'Ukuran gambar maksimal 20 MB.',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $news = News::with('files')
            ->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | UPDATE DATA BERITA
        |--------------------------------------------------------------------------
        */
        $news->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'desc' => $request->desc,
        ]);

        /*
        |--------------------------------------------------------------------------
        | JIKA ADA GAMBAR BARU
        |--------------------------------------------------------------------------
        |
        | Gambar lama:
        | 1. Dihapus dari storage
        | 2. Dihapus dari news_files
        |
        | Kemudian gambar baru disimpan.
        |
        |--------------------------------------------------------------------------
        */
        if ($request->hasFile('file')) {

            foreach ($news->files as $oldFile) {

                // Hapus file lama dari storage
                if (
                    Storage::disk('public')
                        ->exists($oldFile->file)
                ) {
                    Storage::disk('public')
                        ->delete($oldFile->file);
                }

                // Hapus record file lama dari database
                $oldFile->delete();
            }

            // Simpan file baru
            $file = $request->file('file');

            $path = $file->store(
                'news',
                'public'
            );

            NewsFile::create([
                'news_id' => $news->id,
                'file' => $path,
            ]);
        }

        return redirect()
            ->route('News.index')
            ->with(
                'success',
                'Berita berhasil diperbarui.'
            );
    }

    public function destroy($id)
    {
        $news = News::with('files')
            ->findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | HAPUS GAMBAR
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
        | HAPUS BERITA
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