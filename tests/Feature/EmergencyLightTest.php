<?php

namespace Tests\Feature;

use App\Enums\ChecklistCategory;
use App\Enums\Condition;
use App\Enums\LightType;
use App\Models\ChecklistItem;
use App\Models\EmergencyLight;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class EmergencyLightTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::create([
            'name' => ucfirst($role),
            'username' => $role,
            'password' => 'password',
            'role' => $role,
            'is_active' => true,
        ]);
    }

    private function light(LightType $type = LightType::Emergency, array $attributes = []): EmergencyLight
    {
        return EmergencyLight::create($attributes + [
            'type' => $type,
            'code' => EmergencyLight::suggestCode($type),
            'is_active' => true,
        ]);
    }

    public function test_admin_can_add_emergency_light_and_exit_sign(): void
    {
        $admin = $this->user('admin');
        $location = Location::create(['building' => 'Gedung A', 'area' => 'Lorong']);

        $this->actingAs($admin)->get(route('lights.create', ['type' => 'exit_sign']))
            ->assertOk()
            ->assertSee('EXIT-001');

        $this->post(route('lights.store'), [
            'type' => 'emergency',
            'code' => 'el-001',
            'location_id' => $location->id,
            'brand' => 'Philips',
            'is_active' => '1',
        ])->assertRedirect();

        $this->post(route('lights.store'), [
            'type' => 'exit_sign',
            'code' => 'EXIT-001',
            'is_active' => '1',
        ])->assertRedirect();

        $light = EmergencyLight::where('code', 'EL-001')->firstOrFail();
        $this->assertSame(LightType::Emergency, $light->type);

        $this->get(route('lights.index', ['type' => 'exit_sign']))
            ->assertOk()
            ->assertSee('EXIT-001')
            ->assertDontSee('EL-001');

        $this->get(route('lights.show', $light))->assertOk()->assertSee('EL-001')->assertDontSee('QR Code');
    }

    public function test_petugas_can_inspect_light_with_its_own_checklist(): void
    {
        $petugas = $this->user('petugas');
        $light = $this->light();
        $lightItem = ChecklistItem::create(['category' => ChecklistCategory::Emergency, 'name' => 'Lampu menyala saat test', 'sort_order' => 1]);
        $aparItem = ChecklistItem::create(['category' => ChecklistCategory::Apar, 'name' => 'Jarum manometer hijau', 'sort_order' => 1]);
        ChecklistItem::create(['category' => ChecklistCategory::ExitSign, 'name' => 'Panah terbaca', 'sort_order' => 1]);

        $this->actingAs($petugas)->get(route('lights.inspections.create', $light))
            ->assertOk()
            ->assertSee('Lampu menyala saat test')
            ->assertDontSee('Jarum manometer hijau')
            ->assertDontSee('Panah terbaca');

        // Poin checklist milik APAR tidak boleh ikut dikirim.
        $this->post(route('lights.inspections.store', $light), [
            'condition' => 'baik',
            'results' => [
                $lightItem->id => ['result' => 'ok'],
                $aparItem->id => ['result' => 'ok'],
            ],
        ])->assertSessionHasErrors('results');

        $this->post(route('lights.inspections.store', $light), [
            'condition' => 'rusak',
            'notes' => 'Tidak menyala saat listrik diputus',
            'results' => [$lightItem->id => ['result' => 'tidak_ok', 'notes' => 'Baterai soak']],
        ])->assertRedirect();

        $light->refresh();
        $this->assertSame(Condition::Rusak, $light->last_condition);
        $this->assertNotNull($light->last_inspected_at);
        $this->assertDatabaseHas('inspections', ['emergency_light_id' => $light->id, 'extinguisher_id' => null, 'condition' => 'rusak']);
        $this->assertDatabaseHas('inspection_results', ['checklist_item_id' => $lightItem->id, 'result' => 'tidak_ok']);

        $inspection = $light->inspections()->first();
        $this->get(route('inspections.show', $inspection))->assertOk()->assertSee($light->code)->assertSee('Lampu Emergency');
        $this->get(route('inspections.index', ['subject' => 'emergency']))->assertOk()->assertSee($light->code);
        $this->get(route('inspections.index', ['subject' => 'apar']))->assertOk()->assertDontSee($light->code);
        $this->get(route('inspections.export'))->assertOk();
        $this->get(route('dashboard'))->assertOk()->assertSee('Lampu Emergency');
    }

    public function test_inactive_light_cannot_be_inspected(): void
    {
        $light = $this->light(attributes: ['is_active' => false]);

        $this->actingAs($this->user('petugas'))
            ->get(route('lights.inspections.create', $light))
            ->assertNotFound();
    }

    public function test_petugas_opens_inspection_from_light_list_without_qr(): void
    {
        $light = $this->light(LightType::ExitSign);

        $this->actingAs($this->user('petugas'))
            ->get(route('lights.index'))
            ->assertOk()
            ->assertSee(route('lights.inspections.create', $light))
            ->assertDontSee('Cetak QR');

        $this->assertFalse(Route::has('lights.qr'));
    }
}
