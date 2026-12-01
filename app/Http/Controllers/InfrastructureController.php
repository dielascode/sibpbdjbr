<?php

namespace App\Http\Controllers;

use App\Models\Infrastructure;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InfrastructureController extends Controller
{
    public function index(Request $request)
    {
        $query = Infrastructure::query()
            ->select('infrastructures.*')
            ->selectSub(function ($subQuery) {
                $subQuery->from('infrastructure_impacts')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('infrastructure_impacts.infrastructures_id', 'infrastructures.id');
            }, 'pusdalops_usage_count');

        if ($search = $request->query('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $data = $query->get();

        return view('admin.pusdalops.masterdata.infrastructure.index', compact('data'));
    }

    public function create()
    {
        return view('admin.pusdalops.masterdata.infrastructure.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category' => 'required',
        ]);

        Infrastructure::create($validated);

        return redirect()->route('infrastructures.index')->with('success', 'Infrastruktur berhasil dibuat.');
    }

    public function edit($id)
    {
        $data = Infrastructure::findOrFail($id);
        return view('admin.pusdalops.masterdata.infrastructure.edit', compact('data'));
    }

    public function update(Request $request, $id)
    {
        $data = Infrastructure::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string|max:255',
        ]);

        $data->update($validated);

        return redirect()->route('infrastructures.index')->with('success', 'Infrastruktur berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $data = Infrastructure::findOrFail($id);

        // Cek apakah infrastruktur sudah digunakan di data kejadian Pusdalops
        $usageCount = DB::table('infrastructure_impacts')
            ->where('infrastructures_id', $id)
            ->count();

        if ($usageCount > 0) {
            return redirect()
                ->route('infrastructures.index')
                ->with('locked_delete', [
                    'name' => $data->name,
                    'count' => $usageCount,
                ]);
        }

        try {
            $data->delete();

            return redirect()
                ->route('infrastructures.index')
                ->with('success', 'Infrastruktur berhasil dihapus.');
        } catch (QueryException $e) {
            // Failsafe jika terjadi foreign key constraint violation (MySQL error 1451)
            if (($e->errorInfo[1] ?? null) === 1451) {
                return redirect()
                    ->route('infrastructures.index')
                    ->with('locked_delete', [
                        'name' => $data->name,
                        'count' => 1,
                    ]);
            }

            throw $e;
        }
    }
}