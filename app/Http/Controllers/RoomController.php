<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\Room;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public function index(): View
    {
        return view('rooms.index', [
            'rooms' => Room::with('building')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('rooms.form', [
            'room' => new Room(['is_active' => true, 'floor' => 1]),
            'buildings' => Building::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['is_active'] = $request->boolean('is_active');
        Room::create($data);

        return to_route('rooms.index')->with('success', 'Ruangan poli berhasil ditambahkan.');
    }

    public function edit(Room $room): View
    {
        return view('rooms.form', [
            'room' => $room,
            'buildings' => Building::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Room $room): RedirectResponse
    {
        $data = $this->validatedData($request, $room);
        $data['is_active'] = $request->boolean('is_active');
        $room->update($data);

        return to_route('rooms.index')->with('success', 'Ruangan poli berhasil diperbarui.');
    }

    public function destroy(Room $room): RedirectResponse
    {
        $room->delete();

        return to_route('rooms.index')->with('success', 'Ruangan poli berhasil dihapus. Data alat medis tetap tersimpan.');
    }

    private function validatedData(Request $request, ?Room $room = null): array
    {
        return $request->validate([
            'building_id' => ['required', 'integer', 'exists:buildings,id'],
            'name' => ['required', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:30', Rule::unique('rooms', 'code')->ignore($room)],
            'poli_type' => ['required', Rule::in(['Gigi', 'Umum'])],
            'floor' => ['required', 'integer', 'min:1', 'max:100'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }
}
