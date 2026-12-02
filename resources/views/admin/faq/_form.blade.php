@if ($errors->any())
    <div class="mb-5 rounded-lg border border-red-300 bg-red-50 p-4 text-sm text-red-700 dark:border-red-800 dark:bg-red-900/30 dark:text-red-300">
        <ul class="list-disc space-y-1 pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="space-y-5">
    <div>
        <div class="mb-1.5 flex items-center justify-between">
            <label for="question" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Pertanyaan <span class="text-red-500">*</span>
            </label>
            <span id="questionCounter" class="text-xs text-gray-400">
                {{ mb_strlen(old('question', $faq->question ?? '')) }}/255
            </span>
        </div>
        <input type="text"
               id="question"
               name="question"
               value="{{ old('question', $faq->question ?? '') }}"
               maxlength="255"
               required
               oninput="document.getElementById('questionCounter').textContent = this.value.length + '/255'"
               placeholder="Masukkan pertanyaan yang sering diajukan masyarakat..."
               class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-blue-500 focus:outline-none dark:border-gray-700 dark:text-white">
    </div>

    <div>
        <div class="mb-1.5 flex items-center justify-between">
            <label for="answer" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Jawaban <span class="text-red-500">*</span>
            </label>
            <span id="answerCounter" class="text-xs text-gray-400">
                {{ mb_strlen(old('answer', $faq->answer ?? '')) }}/2000
            </span>
        </div>
        <textarea id="answer"
                  name="answer"
                  rows="5"
                  maxlength="2000"
                  required
                  oninput="document.getElementById('answerCounter').textContent = this.value.length + '/2000'"
                  placeholder="Tuliskan jawaban lengkap dan jelas..."
                  class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-blue-500 focus:outline-none dark:border-gray-700 dark:text-white">{{ old('answer', $faq->answer ?? '') }}</textarea>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="sort_order" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                Urutan Tampil <span class="text-red-500">*</span>
            </label>
            <input type="number"
                   id="sort_order"
                   name="sort_order"
                   value="{{ old('sort_order', $faq->sort_order ?? ($nextOrder ?? 1)) }}"
                   min="0"
                   max="999"
                   required
                   oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                   class="w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 focus:border-blue-500 focus:outline-none dark:border-gray-700 dark:text-white">
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Angka lebih kecil akan tampil lebih atas di halaman publik.</p>
        </div>

        <div class="flex items-center sm:pt-6">
            <label class="inline-flex cursor-pointer items-center gap-3">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox"
                       name="is_active"
                       value="1"
                       {{ old('is_active', $faq->is_active ?? true) ? 'checked' : '' }}
                       class="h-5 w-5 rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                    Tampilkan FAQ di halaman publik
                </span>
            </label>
        </div>
    </div>

    <div class="flex items-center justify-end gap-3 border-t border-gray-100 pt-5 dark:border-gray-800">
        <a href="{{ route('faqs.index') }}"
           class="rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
            Batal
        </a>
        <button type="submit"
                class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white hover:bg-blue-700">
            {{ $submitLabel ?? 'Simpan' }}
        </button>
    </div>
</div>
