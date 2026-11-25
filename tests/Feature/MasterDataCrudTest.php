<?php

namespace Tests\Feature;

use App\Models\Building;
use App\Models\MedicalEquipment;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MasterDataCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_facility_management(): void
    {
        $this->get(route('buildings.index'))
            ->assertRedirectToRoute('login');
    }

    public function test_users_without_management_role_cannot_access_facility_management(): void
    {
        $user = User::factory()->create(['role' => 'dokter']);

        $this->actingAs($user)
            ->get(route('buildings.index'))
            ->assertForbidden();
    }

    public function test_dashboard_offers_the_facility_modules(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Ruang Poliklinik')
            ->assertDontSee('Lokasi Gedung')
            ->assertDontSee('Inventaris Alat Medis');
    }

    public function test_room_polyclinic_page_exposes_all_facility_modules(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)
            ->get(route('rooms.index'))
            ->assertOk()
            ->assertSee('Lokasi Gedung')
            ->assertSee('Ruangan Poli')
            ->assertSee('Inventaris Alat Medis')
            ->assertSee(route('buildings.index'))
            ->assertSee(route('equipment.index'));
    }

    public function test_facility_list_and_form_pages_render(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $building = Building::create([
            'name' => 'Gedung A',
            'code' => 'GDG-A',
            'floor_count' => 2,
        ]);
        $room = Room::create([
            'building_id' => $building->id,
            'name' => 'Poli Umum',
            'code' => 'POL-UMUM-01',
            'poli_type' => 'Umum',
            'floor' => 1,
            'is_active' => true,
        ]);
        $equipment = MedicalEquipment::create([
            'room_id' => $room->id,
            'code' => 'INV-001',
            'name' => 'Tensimeter',
            'category' => 'Pemeriksaan',
            'quantity' => 1,
            'unit' => 'unit',
            'condition' => 'baik',
            'purchased_at' => '2025-01-15',
        ]);

        $this->actingAs($user);

        foreach ([
            route('buildings.index'),
            route('buildings.create'),
            route('buildings.edit', $building),
            route('rooms.index'),
            route('rooms.create'),
            route('rooms.edit', $room),
            route('equipment.index'),
            route('equipment.create'),
            route('equipment.edit', $equipment),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_buildings_can_be_created_updated_and_cannot_be_deleted_while_in_use(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)
            ->post(route('buildings.store'), [
                'name' => 'Gedung Utama',
                'code' => 'GDG-01',
                'address' => 'Jl. Sehat No. 1',
                'floor_count' => 3,
            ])
            ->assertRedirectToRoute('buildings.index');

        $building = Building::firstOrFail();
        $this->assertDatabaseHas('buildings', ['id' => $building->id, 'name' => 'Gedung Utama']);

        $this->put(route('buildings.update', $building), [
            'name' => 'Gedung Pelayanan',
            'code' => 'GDG-01',
            'address' => 'Jl. Sehat No. 2',
            'floor_count' => 4,
        ])->assertRedirectToRoute('buildings.index');
        $this->assertDatabaseHas('buildings', ['id' => $building->id, 'name' => 'Gedung Pelayanan']);

        Room::create([
            'building_id' => $building->id,
            'name' => 'Poli Umum 1',
            'code' => 'POL-UMUM-01',
            'poli_type' => 'Umum',
            'floor' => 1,
            'is_active' => true,
        ]);

        $this->delete(route('buildings.destroy', $building))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertDatabaseHas('buildings', ['id' => $building->id]);
    }

    public function test_buildings_without_rooms_can_be_deleted(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $building = Building::create([
            'name' => 'Gedung Lama',
            'code' => 'GDG-LAMA',
            'floor_count' => 1,
        ]);

        $this->actingAs($user)
            ->delete(route('buildings.destroy', $building))
            ->assertRedirectToRoute('buildings.index');

        $this->assertDatabaseMissing('buildings', ['id' => $building->id]);
    }

    public function test_rooms_can_be_created_updated_and_deleted_without_deleting_equipment(): void
    {
        $user = User::factory()->create(['role' => 'petugas']);
        $building = Building::create([
            'name' => 'Gedung A',
            'code' => 'GDG-A',
            'floor_count' => 2,
        ]);

        $this->actingAs($user)
            ->post(route('rooms.store'), [
                'building_id' => $building->id,
                'name' => 'Poli Gigi 1',
                'code' => 'POL-GIGI-01',
                'poli_type' => 'Gigi',
                'floor' => 1,
                'is_active' => '1',
            ])
            ->assertRedirectToRoute('rooms.index');

        $room = Room::firstOrFail();
        $this->assertDatabaseHas('rooms', ['id' => $room->id, 'is_active' => 1]);

        $this->put(route('rooms.update', $room), [
            'building_id' => $building->id,
            'name' => 'Poli Umum 1',
            'code' => 'POL-GIGI-01',
            'poli_type' => 'Umum',
            'floor' => 2,
            'is_active' => '0',
        ])->assertRedirectToRoute('rooms.index');
        $this->assertDatabaseHas('rooms', ['id' => $room->id, 'poli_type' => 'Umum', 'is_active' => 0]);

        $equipment = MedicalEquipment::create([
            'room_id' => $room->id,
            'code' => 'INV-ROOM-01',
            'name' => 'Tensimeter',
            'category' => 'Pemeriksaan',
            'quantity' => 1,
            'unit' => 'unit',
            'condition' => 'baik',
        ]);

        $this->delete(route('rooms.destroy', $room))->assertRedirectToRoute('rooms.index');
        $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
        $this->assertDatabaseHas('medical_equipment', ['id' => $equipment->id, 'room_id' => null]);
    }

    public function test_equipment_can_be_created_updated_and_deleted(): void
    {
        $user = User::factory()->create(['role' => 'admin']);
        $building = Building::create([
            'name' => 'Gedung A',
            'code' => 'GDG-A',
            'floor_count' => 2,
        ]);
        $room = Room::create([
            'building_id' => $building->id,
            'name' => 'Poli Umum',
            'code' => 'POL-UMUM-01',
            'poli_type' => 'Umum',
            'floor' => 1,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post(route('equipment.store'), [
                'room_id' => $room->id,
                'code' => 'INV-001',
                'name' => 'Tensimeter',
                'category' => 'Alat pemeriksaan',
                'quantity' => 2,
                'unit' => 'unit',
                'condition' => 'baik',
                'purchased_at' => '2025-01-15',
            ])
            ->assertRedirectToRoute('equipment.index');

        $item = MedicalEquipment::firstOrFail();
        $this->assertDatabaseHas('medical_equipment', ['id' => $item->id, 'quantity' => 2]);

        $this->put(route('equipment.update', $item), [
            'room_id' => $room->id,
            'code' => 'INV-001',
            'name' => 'Tensimeter Digital',
            'category' => 'Alat pemeriksaan',
            'quantity' => 3,
            'unit' => 'buah',
            'condition' => 'perlu_perbaikan',
            'purchased_at' => '2025-01-15',
            'notes' => 'Perlu kalibrasi',
        ])->assertRedirectToRoute('equipment.index');
        $this->assertDatabaseHas('medical_equipment', [
            'id' => $item->id,
            'name' => 'Tensimeter Digital',
            'quantity' => 3,
            'condition' => 'perlu_perbaikan',
        ]);

        $this->delete(route('equipment.destroy', $item))->assertRedirectToRoute('equipment.index');
        $this->assertDatabaseMissing('medical_equipment', ['id' => $item->id]);
    }

    public function test_invalid_room_and_equipment_input_is_rejected(): void
    {
        $user = User::factory()->create(['role' => 'admin']);

        $this->actingAs($user)
            ->post(route('rooms.store'), [
                'building_id' => 12345,
                'name' => 'Ruangan',
                'code' => 'ROOM-01',
                'poli_type' => 'Anak',
                'floor' => 1,
            ])
            ->assertSessionHasErrors(['building_id', 'poli_type']);

        $this->post(route('equipment.store'), [
            'code' => 'INV-001',
            'name' => 'Alat',
            'category' => 'Pemeriksaan',
            'quantity' => -1,
            'unit' => 'unit',
            'condition' => 'rusak',
        ])->assertSessionHasErrors(['quantity', 'condition']);
    }
}
