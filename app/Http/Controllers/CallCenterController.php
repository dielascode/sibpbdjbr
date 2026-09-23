<?php

namespace App\Http\Controllers;
use App\Models\CallCenter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CallCenterController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $callCenters = CallCenter::with('user')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                        ->orWhere('phone_number', 'like', '%' . $search . '%')
                        ->orWhere('address', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->get();

        return view('admin.call_center.index', compact('callCenters'));
    }

    public function create()
    {
        return view('admin.call_center.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'address' => 'required|string|max:255',
        ]);

        // $validated['user_id'] = Auth::id();
        $validated['user_id'] = 2;

        CallCenter::create($validated);

        return redirect()
            ->route('call_centers.index')
            ->with('success', 'Data call center berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $callCenter = CallCenter::findOrFail($id);

        return view('admin.call_center.edit', compact('callCenter'));
    }

    public function update(Request $request, $id)
    {
        $callCenter = CallCenter::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'address' => 'required|string|max:255',
        ]);

        $callCenter->update($validated);

        return redirect()
            ->route('call_centers.index')
            ->with('success', 'Data call center berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $callCenter = CallCenter::findOrFail($id);

        $callCenter->delete();

        return redirect()
            ->route('call_centers.index')
            ->with('success', 'Data call center berhasil dihapus.');
    }
}
