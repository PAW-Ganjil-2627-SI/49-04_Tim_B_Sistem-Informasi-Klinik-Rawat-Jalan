<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DokterController extends Controller
{
    public function index()
    {
        $dokters = Dokter::orderBy('nama')->get();
        return view('dokter.index', compact('dokters'));
    }

    public function create()
    {
        return view('dokter.form', ['dokter' => new Dokter()]);
    }

    public function store(Request $request)
    {
        Dokter::create($this->validated($request));

        return redirect()->route('dokter.index')
            ->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function edit(Dokter $dokter)
    {
        return view('dokter.form', compact('dokter'));
    }

    public function update(Request $request, Dokter $dokter)
    {
        $dokter->update($this->validated($request, $dokter->id));

        return redirect()->route('dokter.index')
            ->with('success', 'Data dokter berhasil diubah.');
    }

    public function destroy(Dokter $dokter)
    {
        $dokter->delete();

        return redirect()->route('dokter.index')
            ->with('success', 'Data dokter berhasil dihapus.');
    }

    private function validated(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'nama'         => 'required|string|max:255',
            'sip'          => ['required', 'string', 'max:255', Rule::unique('dokter', 'sip')->ignore($id)],
            'spesialisasi' => 'required|string|max:255',
            'nomor'        => 'required|string|max:20',
            'email'        => 'required|email|max:255',
        ], [
            'required' => ':attribute wajib diisi.',
            'email'    => 'Format email tidak valid.',
            'unique'   => ':attribute sudah terdaftar.',
        ]);
    }
}