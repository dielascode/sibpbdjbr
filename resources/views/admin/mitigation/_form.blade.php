@php
    $m = $mitigation ?? null;
    $base = asset('assets/informasi');

    $input = 'h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90';
    $area  = 'w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-300 focus:outline-hidden focus:ring-3 focus:ring-brand-500/10 dark:border-gray-700 dark:bg-gray-900 dark:text-white/90';
    $label = 'mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400';
    $file  = 'w-full rounded-lg border border-gray-300 text-sm text-gray-500 file:mr-4 file:border-0 file:border-r file:border-gray-200 file:bg-gray-50 file:px-4 file:py-2.5 file:text-sm file:text-gray-700 dark:border-gray-700';

    $stages = old('stages', $m
        ? collect($m->stages ?? [])->map(fn ($s) => [
            'tab' => $s['tab'],
            'title' => $s['title'],
            'steps' => implode("\n", $s['steps'] ?? []),
            'old_poster' => $s['poster'] ?? null,
        ])->values()->all()
        : [
            ['tab' => 'Pencegahan', 'title' => '', 'steps' => '', 'old_poster' => null],
            ['tab' => 'Saat Peringatan', 'title' => '', 'steps' => '', 'old_poster' => null],
            ['tab' => 'Saat & Sesudah', 'title' => '', 'steps' => '', 'old_poster' => null],
        ]);

    $groups = old('tips_groups', $m
        ? collect($m->tips_groups ?? [])->map(fn ($g) => [
            'label' => $g['label'] ?? '',
            'items' => implode("\n", $g['items'] ?? []),
        ])->values()->all()
        : [['label' => 'Pra Bencana', 'items' => '']]);
@endphp

@if ($errors->any())
    <div class="mb-5 rounded-lg border border-error-300 bg-error-50 px-4 py-3 text-sm text-error-700">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
        </ul>
    </div>
@endif

<div x-data="{ stages: @js($stages), groups: @js($groups) }" class="space-y-8">

    {{-- ===== 1. INFO UTAMA ===== --}}
    <section>
        <h4 class="mb-4 text-lg font-medium text-gray-800 dark:text-white/90">Informasi Utama</h4>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label class="{{ $label }}">Nama Bencana</label>
                <input type="text" name="name" value="{{ old('name', $m?->name) }}" class="{{ $input }}" placeholder="Contoh: Erupsi Gunung Api" required>
            </div>
            <div>
                <label class="{{ $label }}">Urutan di Sidebar</label>
                <input type="number" min="0" name="sort_order" value="{{ old('sort_order', $m?->sort_order ?? 0) }}" class="{{ $input }}">
            </div>
            <div class="md:col-span-2">
                <label class="{{ $label }}">Penjelasan Singkat</label>
                <textarea name="lead" rows="3" class="{{ $area }}" placeholder="Ringkasan yang tampil di bawah judul">{{ old('lead', $m?->lead) }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="{{ $label }}">Foto Utama (jpg/png/webp, maks 4 MB)</label>
                @if ($m?->photo)
                    <img src="{{ $base.'/'.$m->photo }}" class="mb-2 h-28 rounded-lg object-cover" alt="Foto utama">
                @endif
                <input type="file" name="photo" accept="image/*" class="{{ $file }}">
            </div>
        </div>
        <p class="mt-3 text-xs text-gray-500">Status "Segera" muncul otomatis selama tahap dan tips masih kosong.</p>
    </section>

    {{-- ===== 2. TAHAP MITIGASI ===== --}}
    <section>
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h4 class="text-lg font-medium text-gray-800 dark:text-white/90">Tahap Mitigasi</h4>
                <p class="text-xs text-gray-500">Maksimal 5 tahap. Tulis satu langkah per baris. Poster tahap otomatis tampil juga di Materi Resmi BPBD.</p>
            </div>
            <button type="button" x-show="stages.length < 5"
                    @click="stages.push({tab:'', title:'', steps:'', old_poster:null})"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50 dark:border-gray-700">+ Tambah Tahap</button>
        </div>

        <div class="space-y-5">
            <template x-for="(s, i) in stages" :key="i">
                <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                    <div class="mb-3 flex items-center justify-between">
                        <span class="text-sm font-semibold text-brand-500" x-text="'Tahap ' + (i + 1)"></span>
                        <button type="button" x-show="stages.length > 1" @click="stages.splice(i, 1)"
                                class="text-xs text-error-600 hover:underline">Hapus tahap</button>
                    </div>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label class="{{ $label }}">Nama Tab</label>
                            <input type="text" :name="`stages[${i}][tab]`" x-model="s.tab" class="{{ $input }}" placeholder="Pencegahan">
                        </div>
                        <div>
                            <label class="{{ $label }}">Judul Tahap</label>
                            <input type="text" :name="`stages[${i}][title]`" x-model="s.title" class="{{ $input }}" placeholder="Tindakan untuk Mencegah ...">
                        </div>
                        <div class="md:col-span-2">
                            <label class="{{ $label }}">Langkah (satu per baris)</label>
                            <textarea :name="`stages[${i}][steps]`" x-model="s.steps" rows="5" class="{{ $area }}"></textarea>
                        </div>
                        <div class="md:col-span-2">
                            <label class="{{ $label }}">Poster Tahap (opsional)</label>
                            <template x-if="s.old_poster">
                                <img :src="'{{ $base }}/' + s.old_poster" class="mb-2 h-28 rounded-lg object-cover" alt="Poster tahap">
                            </template>
                            <input type="hidden" :name="`stages[${i}][old_poster]`" :value="s.old_poster">
                            <input type="file" :name="`stages[${i}][poster]`" accept="image/*" class="{{ $file }}">
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </section>

    {{-- ===== 3. EDUKASI TAMBAHAN ===== --}}
    <section>
        <h4 class="mb-4 text-lg font-medium text-gray-800 dark:text-white/90">Edukasi Tambahan (Tips Siaga)</h4>
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <label class="{{ $label }}">Judul Tips</label>
                <input type="text" name="tips_title" value="{{ old('tips_title', $m?->tips_title) }}" class="{{ $input }}" placeholder="Tips Siaga Erupsi Gunung Api">
            </div>
            <div>
                <label class="{{ $label }}">Infografis Tips (tampil juga di Materi Resmi)</label>
                @if ($m?->tips_poster)
                    <img src="{{ $base.'/'.$m->tips_poster }}" class="mb-2 h-28 rounded-lg object-cover" alt="Infografis tips">
                @endif
                <input type="file" name="tips_poster" accept="image/*" class="{{ $file }}">
            </div>
        </div>

        <div class="mt-5 space-y-4">
            <template x-for="(g, i) in groups" :key="i">
                <div class="rounded-xl border border-gray-200 p-4 dark:border-gray-800">
                    <div class="mb-3 flex items-center justify-between">
                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-300" x-text="'Kelompok ' + (i + 1)"></span>
                        <button type="button" @click="groups.splice(i, 1)" class="text-xs text-error-600 hover:underline">Hapus kelompok</button>
                    </div>
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="{{ $label }}">Label (mis. Pra Bencana)</label>
                            <input type="text" :name="`tips_groups[${i}][label]`" x-model="g.label" class="{{ $input }}">
                        </div>
                        <div>
                            <label class="{{ $label }}">Poin (satu per baris)</label>
                            <textarea :name="`tips_groups[${i}][items]`" x-model="g.items" rows="4" class="{{ $area }}"></textarea>
                        </div>
                    </div>
                </div>
            </template>
            <button type="button" x-show="groups.length < 5" @click="groups.push({label:'', items:''})"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm hover:bg-gray-50 dark:border-gray-700">+ Tambah Kelompok Tips</button>
        </div>
    </section>

    <div class="flex justify-end gap-3 border-t border-gray-200 pt-5 dark:border-gray-800">
        <a href="{{ route('mitigations.index') }}" class="rounded-lg border border-gray-300 px-5 py-2.5 text-sm hover:bg-gray-50 dark:border-gray-700">Batal</a>
        <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white hover:bg-brand-600">Simpan</button>
    </div>
</div>