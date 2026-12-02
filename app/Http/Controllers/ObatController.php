<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index()
    {
        $obats = Obat::latest()->get();
        return view('obat.index', compact('obats'));
    }

    public function create()
    {
        return view('obat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_obat'  => 'required|string|max:100',
            'jenis_obat' => 'required|in:Tablet,Sirup,Kapsul',
            'dosis'      => 'required|string|max:100',
            'harga'      => 'required|integer|min:0',
        ]);

        Obat::create($validated);

        return redirect()->route('obat.index')->with('success', $validated['nama_obat'] . ' berhasil ditambahkan.');
    }

    public function edit(Obat $obat)
    {
        return view('obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $validated = $request->validate([
            'nama_obat'  => 'required|string|max:100',
            'jenis_obat' => 'required|in:Tablet,Sirup,Kapsul',
            'dosis'      => 'required|string|max:100',
            'harga'      => 'required|integer|min:0',
        ]);

        $obat->update($validated);

        return redirect()->route('obat.index')->with('success', $validated['nama_obat'] . ' berhasil diperbarui.');
    }

    public function destroy(Obat $obat)
    {
        $nama = $obat->nama_obat;
        $obat->delete();

        return redirect()->route('obat.index')->with('success', $nama . ' berhasil dihapus.');
    }
}