@php
    $n = $news ?? null;

    $input = 'h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90';
    $area  = 'w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90';
    $label = 'mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400';
    $file  = 'w-full rounded-lg border border-gray-300 text-sm text-gray-500 file:mr-4 file:border-0 file:border-r file:border-gray-200 file:bg-gray-50 file:px-4 file:py-2.5 file:text-sm file:text-gray-700 dark:border-gray-700';
    $hint  = 'mt-1.5 text-xs text-gray-500';
@endphp

@if ($errors->any())
    <div class="mb-5 rounded-lg border border-error-300 bg-error-50 px-4 py-3 text-sm text-error-700">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label class="{{ $label }}">Judul Berita</label>
        <input type="text" name="title" value="{{ old('title', $n?->title) }}" class="{{ $input }}" placeholder="Masukkan judul berita" required>
        <p class="{{ $hint }}">Judul 10-150 karakter. Wajib mengandung huruf dan hanya menggunakan tanda baca berita yang wajar.</p>
    </div>

    <div>
        <label class="{{ $label }}">Kategori Berita</label>
        <select name="category_id" class="{{ $input }}" required>
            <option value="">Pilih Kategori Berita</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $n?->category_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="grid grid-cols-2 gap-5">
        <div>
            <label class="{{ $label }}">Tanggal Terbit</label>
            <input type="date" name="published_at" value="{{ old('published_at', $n?->published_at?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" class="{{ $input }}" required>
        </div>
        <div>
            <label class="{{ $label }}">Status</label>
            <select name="status" class="{{ $input }}">
                <option value="terbit" @selected(old('status', $n?->status ?? 'terbit') === 'terbit')>Terbit</option>
                <option value="draf" @selected(old('status', $n?->status) === 'draf')>Draf</option>
            </select>
        </div>
    </div>

    <div class="md:col-span-2">
        <label class="{{ $label }}">Ringkasan</label>
        <textarea name="summary" rows="3" maxlength="250" class="{{ $area }}" placeholder="Satu atau dua kalimat pembuka berita" required>{{ old('summary', $n?->summary) }}</textarea>
        <p class="{{ $hint }}">20-250 karakter. Tampil sebagai paragraf pembuka di halaman berita dan cuplikan di kartu.</p>
    </div>

    <div class="md:col-span-2">
        <label class="{{ $label }}">Isi Berita</label>
        <textarea name="desc" rows="10" class="{{ $area }}" placeholder="Tulis isi berita" required>{{ old('desc', $n?->desc) }}</textarea>
        <p class="{{ $hint }}">Minimal 50 dan maksimal 10.000 karakter. Pisahkan paragraf dengan satu baris kosong.</p>
    </div>

    <div class="md:col-span-2">
        <label class="{{ $label }}">Gambar Berita</label>
        @if ($n?->cover())
+            <img src="{{ asset($n->cover()) }}" class="mb-2 h-32 rounded-lg object-cover" alt="Gambar berita">
         @endif
        <input type="file" name="image" accept="image/*" class="{{ $file }}" @required(! $n)>
        <p class="{{ $hint }}">Format: JPG, JPEG, PNG, WEBP. Maksimal 4 MB. {{ $n ? 'Kosongkan jika tidak ingin mengganti gambar.' : 'Wajib diisi.' }}</p>
    </div>
</div>

<div class="mt-6 flex justify-end gap-3 border-t border-gray-200 pt-5 dark:border-gray-800">
    <a href="{{ route('News.index') }}" class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm hover:bg-gray-50 dark:border-gray-700">Batal</a>
    <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">Simpan</button>
</div>