<?php

namespace App\Http\Controllers;

use App\Models\Workshop;
use Illuminate\Http\Request;

class WorkshopController extends Controller
{
    public function index()
    {
        $workshops = Workshop::latest()->get();
        return view('workshops.index', compact('workshops'));
    }

    public function create()
    {
        return view('workshops.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bengkel' => 'required|string|max:100',
            'spesialis'    => 'required|string|max:100',
            'no_telepon'   => 'nullable|string|max:25',
            'alamat'       => 'nullable|string',
        ]);

        Workshop::create($validated);

        return redirect()->route('workshops.index')
            ->with('success', 'Data mitra bengkel berhasil ditambahkan.');
    }

    public function edit(Workshop $workshop)
    {
        return view('workshops.edit', compact('workshop'));
    }

    public function update(Request $request, Workshop $workshop)
    {
        $validated = $request->validate([
            'nama_bengkel' => 'required|string|max:100',
            'spesialis'    => 'required|string|max:100',
            'no_telepon'   => 'nullable|string|max:25',
            'alamat'       => 'nullable|string',
        ]);

        $workshop->update($validated);

        return redirect()->route('workshops.index')
            ->with('success', 'Data mitra bengkel berhasil diperbarui.');
    }

    public function destroy(Workshop $workshop)
    {
        $workshop->delete();

        return redirect()->route('workshops.index')
            ->with('success', 'Data mitra bengkel berhasil dihapus.');
    }
}