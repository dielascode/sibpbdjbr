<?php

namespace App\Http\Controllers;

use App\Models\Tools;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Http\Request;

class ToolsController extends Controller
{
    public function index()
    {
        $tools=Tools::all();

        return view('admin.tools.index',  compact('tools'));
    }
    public function create()
    {
        return view('admin.tools.create');
    }

    public  function store(Request $request)
    {
       $validated = $request->validate([
           'name' => [
               'required',
               'string',
               'max:255',
           ],

           'qty' => [
            'required',
            'integer',
            'max:1000',
           ],

           'status' => [
            'required',
            'in:tersedia,kosong',
           ],

           'condition' => [
            'required',
            'in:baik,rusak',
           ],

       ]);

       Tools::create([
            'name' => $validated['name'],
            'qty' => $validated['qty'],
            'status' => $validated['status'],
            'condition' => $validated['condition'],
       ]);

       return redirect()
            ->route('tools.index')
            ->with('Success', 'Data Peralatan berhasil disimpan.');


    }

}
