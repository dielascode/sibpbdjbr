<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Category;
use App\Models\NewsFile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with([
            'category',
            'user',
            'files'
        ])->latest()->get();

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
                | VALIDASI JUDUL BERITA
                |--------------------------------------------------------------------------
                */
                'title' => [
                    'required',
                    'string',
                    'min:10',
                    'max:150',
                    'unique:news,title', // Mencegah redundansi data berita

                    // Wajib mengandung setidaknya satu kata huruf (tidak boleh angka saja seperti 0000000)
                    'regex:/[a-zA-Z]/',

                    // Hanya karakter umum berita: Huruf, Angka, Spasi, tanda baca standar: , . : - ' " ! ? / % ( )
                    'regex:/^[a-zA-Z0-9\s.,:\-\'"!?\/%()]+$/u',

                    // Larangan URL
                    'not_regex:/https?:\/\/|www\./i',

                    // Larangan HTML script
                    'not_regex:/<[^>]*>/',

                    // Larangan tanda baca berulang (contoh: ??? atau !!! atau ...)
                    'not_regex:/([!?.,:\-])\1{2,}/',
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
                    'not_regex:/([!?.,:;])\1{3,}/',
                ],

                /*
                |--------------------------------------------------------------------------
                | VALIDASI FILE GAMBAR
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
                'category_id.required' => 'Kategori berita wajib dipilih.',
                'category_id.exists'   => 'Kategori berita tidak valid.',
                'title.required'       => 'Judul berita wajib diisi.',
                'title.min'            => 'Judul berita minimal 10 karakter.',
                'title.max'            => 'Judul berita maksimal 150 karakter.',
                'title.unique'         => 'Judul berita ini sudah ada (terjadi duplikasi data). Harap gunakan judul lain.',
                'title.regex'          => 'Judul berita harus mengandung huruf dan hanya boleh menggunakan tanda baca standar berita (.,:;!?\'"()-%/).',
                'title.not_regex'      => 'Judul berita tidak boleh berisi format URL, tag HTML, atau pengulangan tanda baca berlebih.',
                'desc.required'        => 'Deskripsi berita wajib diisi.',
                'desc.min'             => 'Deskripsi berita minimal 20 karakter.',
                'desc.max'             => 'Deskripsi berita maksimal 5.000 karakter.',
                'desc.regex'           => 'Deskripsi berita harus berisi tulisan yang valid.',
                'desc.not_regex'       => 'Deskripsi berita mengandung format, URL, atau simbol yang tidak diperbolehkan.',
                'file.file'            => 'File berita tidak valid.',
                'file.mimes'           => 'File berita harus berupa JPG, JPEG, PNG, WEBP, GIF, atau BMP.',
                'file.max'             => 'Ukuran gambar maksimal 20 MB.',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::where('role', 'admin_pusdalop')->first() ?? auth()->user();

        if (!$user) {
            return back()
                ->withInput()
                ->with('error', 'User admin pusdalop / pembuat belum tersedia.');
        }

        $news = News::create([
            'category_id' => $request->category_id,
            'user_id'     => $user->id,
            'title'       => trim($request->title),
            'desc'        => trim($request->desc),
        ]);

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('news', 'public');

            NewsFile::create([
                'news_id' => $news->id,
                'file'    => $path,
            ]);
        }

        return redirect()
            ->route('News.index')
            ->with('success', 'Berita berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $news = News::with([
            'category',
            'files',
            'user'
        ])->findOrFail($id);

        $categories = Category::all();

        return view('admin.news.edit', compact('news', 'categories'));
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
                'title' => [
                    'required',
                    'string',
                    'min:10',
                    'max:150',
                    Rule::unique('news', 'title')->ignore($id), // Mencegah judul duplikat kecuali milik data ini sendiri
                    'regex:/[a-zA-Z]/',
                    'regex:/^[a-zA-Z0-9\s.,:\-\'"!?\/%()]+$/u',
                    'not_regex:/https?:\/\/|www\./i',
                    'not_regex:/<[^>]*>/',
                    'not_regex:/([!?.,:\-])\1{2,}/',
                ],
                'desc' => [
                    'required',
                    'string',
                    'min:20',
                    'max:5000',
                    'regex:/\p{L}/u',
                    'not_regex:/<[^>]*>/',
                    'not_regex:/https?:\/\/|www\./i',
                    'not_regex:/([!?.,:;])\1{3,}/',
                ],
                'file' => [
                    'nullable',
                    'file',
                    'mimes:jpg,jpeg,png,webp,gif,bmp',
                    'max:20480',
                ],
            ],
            [
                'category_id.required' => 'Kategori berita wajib dipilih.',
                'category_id.exists'   => 'Kategori berita tidak valid.',
                'title.required'       => 'Judul berita wajib diisi.',
                'title.min'            => 'Judul berita minimal 10 karakter.',
                'title.max'            => 'Judul berita maksimal 150 karakter.',
                'title.unique'         => 'Judul berita ini sudah digunakan pada berita lain.',
                'title.regex'          => 'Judul berita harus mengandung huruf dan hanya boleh menggunakan tanda baca standar berita (.,:;!?\'"()-%/).',
                'title.not_regex'      => 'Judul berita tidak boleh berisi format URL, tag HTML, atau pengulangan tanda baca berlebih.',
                'desc.required'        => 'Deskripsi berita wajib diisi.',
                'desc.min'             => 'Deskripsi berita minimal 20 karakter.',
                'desc.max'             => 'Deskripsi berita maksimal 5.000 karakter.',
                'desc.regex'           => 'Deskripsi berita harus berisi tulisan yang valid.',
                'desc.not_regex'       => 'Deskripsi berita mengandung format, URL, atau simbol yang tidak diperbolehkan.',
                'file.file'            => 'File berita tidak valid.',
                'file.mimes'           => 'File berita harus berupa JPG, JPEG, PNG, WEBP, GIF, atau BMP.',
                'file.max'             => 'Ukuran gambar maksimal 20 MB.',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $news = News::with('files')->findOrFail($id);

        $news->update([
            'category_id' => $request->category_id,
            'title'       => trim($request->title),
            'desc'        => trim($request->desc),
        ]);

        if ($request->hasFile('file')) {
            foreach ($news->files as $oldFile) {
                if (Storage::disk('public')->exists($oldFile->file)) {
                    Storage::disk('public')->delete($oldFile->file);
                }
                $oldFile->delete();
            }

            $file = $request->file('file');
            $path = $file->store('news', 'public');

            NewsFile::create([
                'news_id' => $news->id,
                'file'    => $path,
            ]);
        }

        return redirect()
            ->route('News.index')
            ->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $news = News::with('files')->findOrFail($id);

        foreach ($news->files as $file) {
            if (Storage::disk('public')->exists($file->file)) {
                Storage::disk('public')->delete($file->file);
            }
            $file->delete();
        }

        $news->delete();

        return redirect()
            ->route('News.index')
            ->with('success', 'Berita berhasil dihapus.');
    }
}