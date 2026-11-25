<?php

namespace App\Http\Controllers;

use App\Models\MedicalEquipment;
use App\Models\Room;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MedicalEquipmentController extends Controller
{
    public function index(): View
    {
        return view('equipment.index', [
            'equipment' => MedicalEquipment::with('room.building')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('equipment.form', [
            'item' => new MedicalEquipment(['quantity' => 1, 'unit' => 'unit', 'condition' => 'baik']),
            'rooms' => Room::with('building')->orderBy('name')->get(),
            'conditions' => ['baik', 'perlu_perbaikan', 'tidak_layak'],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        MedicalEquipment::create($this->validatedData($request));

        return to_route('equipment.index')->with('success', 'Alat medis berhasil ditambahkan.');
    }

    public function edit(MedicalEquipment $medicalEquipment): View
    {
        return view('equipment.form', [
            'item' => $medicalEquipment,
            'rooms' => Room::with('building')->orderBy('name')->get(),
            'conditions' => ['baik', 'perlu_perbaikan', 'tidak_layak'],
        ]);
    }

    public function update(Request $request, MedicalEquipment $medicalEquipment): RedirectResponse
    {
        $medicalEquipment->update($this->validatedData($request, $medicalEquipment));

        return to_route('equipment.index')->with('success', 'Alat medis berhasil diperbarui.');
    }

    public function destroy(MedicalEquipment $medicalEquipment): RedirectResponse
    {
        $medicalEquipment->delete();

        return to_route('equipment.index')->with('success', 'Alat medis berhasil dihapus.');
    }

    private function validatedData(Request $request, ?MedicalEquipment $item = null): array
    {
        return $request->validate([
            'room_id' => ['nullable', 'integer', 'exists:rooms,id'],
            'code' => ['required', 'string', 'max:30', Rule::unique('medical_equipment', 'code')->ignore($item)],
            'name' => ['required', 'string', 'max:150'],
            'category' => ['required', 'string', 'max:80'],
            'quantity' => ['required', 'integer', 'min:0', 'max:100000'],
            'unit' => ['required', 'string', 'max:30'],
            'condition' => ['required', Rule::in(['baik', 'perlu_perbaikan', 'tidak_layak'])],
            'purchased_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
