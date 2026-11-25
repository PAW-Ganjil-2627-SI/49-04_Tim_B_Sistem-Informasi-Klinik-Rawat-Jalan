<?php

namespace App\Http\Controllers;

use App\Models\Building;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BuildingController extends Controller
{
    public function index(): View
    {
        return view('buildings.index', [
            'buildings' => Building::withCount('rooms')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('buildings.form', ['building' => new Building]);
    }

    public function store(Request $request): RedirectResponse
    {
        Building::create($this->validatedData($request));

        return to_route('buildings.index')->with('success', 'Lokasi gedung berhasil ditambahkan.');
    }

    public function edit(Building $building): View
    {
        return view('buildings.form', compact('building'));
    }

    public function update(Request $request, Building $building): RedirectResponse
    {
        $building->update($this->validatedData($request, $building));

        return to_route('buildings.index')->with('success', 'Lokasi gedung berhasil diperbarui.');
    }

    public function destroy(Building $building): RedirectResponse
    {
        if ($building->rooms()->exists()) {
            return back()->with('error', 'Gedung masih memiliki ruangan dan tidak dapat dihapus.');
        }

        $building->delete();

        return to_route('buildings.index')->with('success', 'Lokasi gedung berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Building $building = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:30', Rule::unique('buildings', 'code')->ignore($building)],
            'address' => ['nullable', 'string', 'max:2000'],
            'floor_count' => ['required', 'integer', 'min:1', 'max:100'],
        ]);
    }
}
