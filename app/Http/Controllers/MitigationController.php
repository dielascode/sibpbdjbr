<?php

namespace App\Http\Controllers;

use App\Models\Mitigation;
use Illuminate\Http\UploadedFile;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MitigationController extends Controller
{
    public function index()
    {
        $mitigations = Mitigation::orderBy('sort_order')->orderBy('id')->paginate(15);

        return view('admin.mitigation.index', compact('mitigations'));
    }

    public function create()
    {
        return view('admin.mitigation.create');
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        Mitigation::create([
            'name' => $data['name'],
            'slug' => Str::slug($data['name']),
            'lead' => $data['lead'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'photo' => $request->hasFile('photo')
                ? $this->saveFile($request->file('photo'), $data['name'])
                : null,
            'stages' => $this->buildStages($request),
            'tips_title' => $data['tips_title'] ?? null,
            'tips_poster' => $request->hasFile('tips_poster')
                ? $this->saveFile($request->file('tips_poster'), $data['name'].' tips')
                : null,
            'tips_groups' => $this->buildGroups($request),
        ]);

        return redirect()->route('mitigations.index')
            ->with('success', 'Panduan bencana berhasil ditambahkan.');
    }

    public function edit(Mitigation $mitigation)
    {
        return view('admin.mitigation.edit', compact('mitigation'));
    }

    public function update(Request $request, Mitigation $mitigation)
    {
        $data = $this->validated($request, $mitigation);

        $payload = [
            'name' => $data['name'],            // slug tetap agar URL tidak berubah
            'lead' => $data['lead'] ?? null,
            'sort_order' => $data['sort_order'] ?? 0,
            'stages' => $this->buildStages(
                $request,
                collect($mitigation->stages ?? [])->pluck('poster')->filter()->all()
            ),
            'tips_title' => $data['tips_title'] ?? null,
            'tips_groups' => $this->buildGroups($request),
        ];

        if ($request->hasFile('photo')) {
            $payload['photo'] = $this->saveFile($request->file('photo'), $data['name']);
        }

        if ($request->hasFile('tips_poster')) {
            $payload['tips_poster'] = $this->saveFile($request->file('tips_poster'), $data['name'].' tips');
        }

        $mitigation->update($payload);

        return redirect()->route('mitigations.index')
            ->with('success', 'Panduan bencana berhasil diperbarui.');
    }

    public function destroy(Mitigation $mitigation)
    {
        // File gambar sengaja tidak dihapus karena poster asli BPBD bisa dipakai bersama
        $mitigation->delete();

        return redirect()->route('mitigations.index')
            ->with('success', 'Panduan bencana berhasil dihapus.');
    }

    // ------------------------------------------------------------------

    private function validated(Request $request, ?Mitigation $mitigation = null): array
    {
        $img = 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096';

        return $request->validate([
            'name' => ['required', 'string', 'max:100',
                Rule::unique('mitigations', 'name')->ignore($mitigation?->id)],
            'lead' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0|max:999',
            'photo' => $img,

            'stages' => 'nullable|array|max:5',
            'stages.*.tab' => 'required|string|max:50',
            'stages.*.title' => 'required|string|max:150',
            'stages.*.steps' => 'required|string',
            'stages.*.poster' => $img,
            'stages.*.old_poster' => 'nullable|string',

            'tips_title' => 'nullable|string|max:150',
            'tips_poster' => $img,
            'tips_groups' => 'nullable|array|max:5',
            'tips_groups.*.label' => 'nullable|string|max:50',
            'tips_groups.*.items' => 'nullable|string',
        ], [
            'stages.*.tab.required' => 'Nama tab tahap wajib diisi.',
            'stages.*.title.required' => 'Judul tahap wajib diisi.',
            'stages.*.steps.required' => 'Langkah tahap wajib diisi.',
        ]);
    }

    private function lines(?string $text): array
    {
        return collect(preg_split('/\r\n|\r|\n/', (string) $text))
            ->map(fn ($l) => trim($l))
            ->filter()
            ->values()
            ->all();
    }

    private function buildStages(Request $request, array $existingPosters = []): array
    {
        $stages = [];

        foreach ($request->input('stages', []) as $i => $s) {
            // old_poster hanya dipercaya jika memang milik data ini
            $poster = $s['old_poster'] ?? null;
            if (! in_array($poster, $existingPosters, true)) {
                $poster = null;
            }

            if ($request->hasFile("stages.$i.poster")) {
                $poster = $this->saveFile(
                    $request->file("stages.$i.poster"),
                    $request->input('name').' '.$s['tab']
                );
            }

            $stages[] = [
                'tab' => trim($s['tab']),
                'title' => trim($s['title']),
                'steps' => $this->lines($s['steps']),
                'poster' => $poster,
            ];
        }

        return $stages;
    }

    private function buildGroups(Request $request): array
    {
        return collect($request->input('tips_groups', []))
            ->map(fn ($g) => [
                'label' => trim($g['label'] ?? ''),
                'items' => $this->lines($g['items'] ?? ''),
            ])
            ->filter(fn ($g) => count($g['items']))
            ->values()
            ->all();
    }

    /** Simpan ke public/assets/informasi, kembalikan nama file saja. */
    private function saveFile(UploadedFile $file, string $name): string
    {
        $filename = Str::slug($name).'-'.Str::lower(Str::random(6)).'.'.$file->extension();
        $file->move(public_path('assets/informasi'), $filename);

        return $filename;
    }
}