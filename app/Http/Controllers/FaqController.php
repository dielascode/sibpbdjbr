<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(): View
    {
        $faqs = Faq::ordered()->get();

        return view('admin.faq.index', compact('faqs'));
    }

    public function create(): View
    {
        $nextOrder = (Faq::max('sort_order') ?? 0) + 1;

        return view('admin.faq.create', compact('nextOrder'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'question'   => ['required', 'string', 'min:5', 'max:255'],
            'answer'     => ['required', 'string', 'min:5', 'max:2000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active'  => ['nullable', 'boolean'],
        ], [
            'question.required'   => 'Pertanyaan wajib diisi.',
            'question.min'        => 'Pertanyaan minimal 5 karakter.',
            'question.max'        => 'Pertanyaan maksimal 255 karakter.',
            'answer.required'     => 'Jawaban wajib diisi.',
            'answer.min'          => 'Jawaban minimal 5 karakter.',
            'answer.max'          => 'Jawaban maksimal 2000 karakter.',
            'sort_order.required' => 'Urutan tampil wajib diisi.',
            'sort_order.integer'  => 'Urutan tampil harus berupa angka.',
            'sort_order.min'      => 'Urutan tampil tidak boleh negatif.',
        ]);

        Faq::create([
            'question'   => trim($validated['question']),
            'answer'     => trim($validated['answer']),
            'sort_order' => $validated['sort_order'],
            'is_active'  => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('faqs.index')
            ->with('success', 'Data FAQ berhasil ditambahkan.');
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faq.edit', compact('faq'));
    }

    public function update(Request $request, Faq $faq): RedirectResponse
    {
        $validated = $request->validate([
            'question'   => ['required', 'string', 'min:5', 'max:255'],
            'answer'     => ['required', 'string', 'min:5', 'max:2000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:999'],
            'is_active'  => ['nullable', 'boolean'],
        ], [
            'question.required'   => 'Pertanyaan wajib diisi.',
            'question.min'        => 'Pertanyaan minimal 5 karakter.',
            'question.max'        => 'Pertanyaan maksimal 255 karakter.',
            'answer.required'     => 'Jawaban wajib diisi.',
            'answer.min'          => 'Jawaban minimal 5 karakter.',
            'answer.max'          => 'Jawaban maksimal 2000 karakter.',
            'sort_order.required' => 'Urutan tampil wajib diisi.',
            'sort_order.integer'  => 'Urutan tampil harus berupa angka.',
            'sort_order.min'      => 'Urutan tampil tidak boleh negatif.',
        ]);

        $faq->update([
            'question'   => trim($validated['question']),
            'answer'     => trim($validated['answer']),
            'sort_order' => $validated['sort_order'],
            'is_active'  => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('faqs.index')
            ->with('success', 'Data FAQ berhasil diperbarui.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()
            ->route('faqs.index')
            ->with('success', 'Data FAQ berhasil dihapus.');
    }
}
