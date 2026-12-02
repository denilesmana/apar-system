<?php

namespace Tests\Feature;

use App\Models\Location;
use App\Models\Hydrant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HydrantManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_add_hydrant_with_a_shared_location(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'username' => 'admin',
            'password' => 'password',
            'role' => 'admin',
            'is_active' => true,
        ]);
        $location = Location::create([
            'building' => 'Gedung A',
            'area' => 'Lobi',
        ]);

        $this->actingAs($admin)
            ->get(route('hydrants.create'))
            ->assertOk()
            ->assertSee('Tambah Hydrant');

        $this->actingAs($admin)
            ->post(route('hydrants.store'), [
                'code' => 'hyd-001',
                'location_id' => $location->id,
                'brand' => 'Brand X',
                'serial_number' => 'SN-123',
                'installed_at' => '2025-01-15',
                'is_active' => '1',
                'notes' => 'Dekat pintu utama',
            ])
            ->assertRedirect(route('hydrants.index'));

        $this->assertDatabaseHas('hydrants', [
            'code' => 'HYD-001',
            'location_id' => $location->id,
            'brand' => 'Brand X',
            'serial_number' => 'SN-123',
        ]);

        $this->get(route('hydrants.index'))
            ->assertOk()
            ->assertSee('HYD-001');

        $hydrant = Hydrant::where('code', 'HYD-001')->firstOrFail();
        $this->get(route('hydrants.edit', $hydrant))
            ->assertOk()
            ->assertSee('Ubah HYD-001');

        $this->get(route('locations.index'))
            ->assertOk()
            ->assertSee('1 Hydrant');

        $this->from(route('locations.index'))
            ->delete(route('locations.destroy', $location))
            ->assertRedirect(route('locations.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('locations', ['id' => $location->id]);
    }

    public function test_non_admin_cannot_open_hydrant_creation_form(): void
    {
        $user = User::create([
            'name' => 'Petugas',
            'username' => 'petugas',
            'password' => 'password',
            'role' => 'petugas',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->get(route('hydrants.create'))
            ->assertForbidden();
    }
}
