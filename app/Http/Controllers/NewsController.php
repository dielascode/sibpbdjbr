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
        // Hanya mengambil kategori khusus Berita
        $categories = Category::where('type', 'berita')->get();

        return view('admin.news.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'category_id' => [
                    'required',
                    Rule::exists('categories', 'id')
                        ->where('type', 'berita'),
                ],

                'title' => [
                    'required',
                    'string',
                    'min:10',
                    'max:150',
                    'unique:news,title',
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
                'category_id.required' =>
                    'Kategori berita wajib dipilih.',

                'category_id.exists' =>
                    'Kategori tidak valid atau bukan kategori Berita.',

                'title.required' =>
                    'Judul berita wajib diisi.',

                'title.min' =>
                    'Judul berita minimal 10 karakter.',

                'title.max' =>
                    'Judul berita maksimal 150 karakter.',

                'title.unique' =>
                    'Judul berita ini sudah ada. Harap gunakan judul lain.',

                'title.regex' =>
                    'Judul harus mengandung huruf dan hanya boleh menggunakan karakter yang diperbolehkan.',

                'title.not_regex' =>
                    'Judul tidak boleh berisi URL, tag HTML, atau pengulangan tanda baca berlebihan.',

                'desc.required' =>
                    'Deskripsi berita wajib diisi.',

                'desc.min' =>
                    'Deskripsi berita minimal 20 karakter.',

                'desc.max' =>
                    'Deskripsi berita maksimal 5.000 karakter.',

                'desc.regex' =>
                    'Deskripsi berita harus berisi tulisan yang valid.',

                'desc.not_regex' =>
                    'Deskripsi tidak boleh berisi URL, tag HTML, atau pengulangan tanda baca berlebihan.',

                'file.file' =>
                    'File berita tidak valid.',

                'file.mimes' =>
                    'Gambar harus berformat JPG, JPEG, PNG, WEBP, GIF, atau BMP.',

                'file.max' =>
                    'Ukuran gambar maksimal 20 MB.',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = User::where('role', 'admin_pusdalop')->first()
            ?? auth()->user();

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
            $path = $request->file('file')
                ->store('news', 'public');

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

        // Hanya kategori Berita yang ditampilkan
        $categories = Category::where('type', 'berita')->get();

        return view('admin.news.edit', compact('news', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $validator = Validator::make(
            $request->all(),
            [
                'category_id' => [
                    'required',
                    Rule::exists('categories', 'id')
                        ->where('type', 'berita'),
                ],

                'title' => [
                    'required',
                    'string',
                    'min:10',
                    'max:150',
                    Rule::unique('news', 'title')->ignore($news->id),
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
                'category_id.required' =>
                    'Kategori berita wajib dipilih.',

                'category_id.exists' =>
                    'Kategori tidak valid atau bukan kategori Berita.',

                'title.required' =>
                    'Judul berita wajib diisi.',

                'title.min' =>
                    'Judul berita minimal 10 karakter.',

                'title.max' =>
                    'Judul berita maksimal 150 karakter.',

                'title.unique' =>
                    'Judul berita ini sudah digunakan pada berita lain.',

                'title.regex' =>
                    'Judul harus mengandung huruf dan hanya boleh menggunakan karakter yang diperbolehkan.',

                'title.not_regex' =>
                    'Judul tidak boleh berisi URL, tag HTML, atau pengulangan tanda baca berlebihan.',

                'desc.required' =>
                    'Deskripsi berita wajib diisi.',

                'desc.min' =>
                    'Deskripsi berita minimal 20 karakter.',

                'desc.max' =>
                    'Deskripsi berita maksimal 5.000 karakter.',

                'desc.regex' =>
                    'Deskripsi berita harus berisi tulisan yang valid.',

                'desc.not_regex' =>
                    'Deskripsi tidak boleh berisi URL, tag HTML, atau pengulangan tanda baca berlebihan.',

                'file.file' =>
                    'File berita tidak valid.',

                'file.mimes' =>
                    'Gambar harus berformat JPG, JPEG, PNG, WEBP, GIF, atau BMP.',

                'file.max' =>
                    'Ukuran gambar maksimal 20 MB.',
            ]
        );

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput();
        }

        $news->update([
            'category_id' => $request->category_id,
            'title'       => trim($request->title),
            'desc'        => trim($request->desc),
        ]);

        if ($request->hasFile('file')) {
            // Hapus gambar lama sebelum menyimpan gambar baru
            $news->load('files');

            foreach ($news->files as $oldFile) {
                if (Storage::disk('public')->exists($oldFile->file)) {
                    Storage::disk('public')->delete($oldFile->file);
                }

                $oldFile->delete();
            }

            $path = $request->file('file')
                ->store('news', 'public');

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