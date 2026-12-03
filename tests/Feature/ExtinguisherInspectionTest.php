<?php

namespace Tests\Feature;

use App\Enums\ChecklistCategory;
use App\Models\ChecklistItem;
use App\Models\Extinguisher;
use App\Models\ExtinguisherType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Regresi: inspeksi APAR tetap berjalan setelah tabel inspeksi dipakai bersama lampu darurat.
 */
class ExtinguisherInspectionTest extends TestCase
{
    use RefreshDatabase;

    public function test_apar_inspection_only_uses_apar_checklist(): void
    {
        $petugas = User::create(['name' => 'Budi', 'username' => 'budi', 'password' => 'password', 'role' => 'petugas', 'is_active' => true]);
        $type = ExtinguisherType::create(['name' => 'CO2']);
        $apar = Extinguisher::create(['code' => 'APAR-001', 'extinguisher_type_id' => $type->id, 'capacity_kg' => 3, 'expires_at' => today()->addYear()]);

        $aparItem = ChecklistItem::create(['category' => ChecklistCategory::Apar, 'name' => 'Segel utuh', 'sort_order' => 1]);
        ChecklistItem::create(['category' => ChecklistCategory::Emergency, 'name' => 'Lampu menyala saat test', 'sort_order' => 1]);

        $this->actingAs($petugas)->get(route('inspections.create', $apar))
            ->assertOk()
            ->assertSee('Segel utuh')
            ->assertDontSee('Lampu menyala saat test');

        $this->post(route('inspections.store', $apar), [
            'condition' => 'baik',
            'results' => [$aparItem->id => ['result' => 'ok']],
        ])->assertRedirect();

        $this->assertDatabaseHas('inspections', ['extinguisher_id' => $apar->id, 'emergency_light_id' => null]);
        $this->assertSame('baik', $apar->fresh()->last_condition->value);

        $this->get(route('inspections.index'))->assertOk()->assertSee('APAR-001');
        $this->get(route('dashboard'))->assertOk()->assertSee('APAR-001');
    }

    public function test_admin_manages_checklist_per_category(): void
    {
        $admin = User::create(['name' => 'Admin', 'username' => 'admin', 'password' => 'password', 'role' => 'admin', 'is_active' => true]);
        ChecklistItem::create(['category' => ChecklistCategory::Apar, 'name' => 'Segel utuh', 'sort_order' => 1]);

        $this->actingAs($admin)->post(route('checklist.store'), [
            'category' => 'exit_sign',
            'name' => 'Panah terbaca jelas',
            'sort_order' => 1,
            'is_active' => '1',
        ])->assertRedirect(route('checklist.index', ['category' => 'exit_sign']));

        $this->get(route('checklist.index', ['category' => 'exit_sign']))
            ->assertOk()
            ->assertSee('Panah terbaca jelas')
            ->assertDontSee('Segel utuh');

        $this->get(route('checklist.index'))
            ->assertOk()
            ->assertSee('Segel utuh')
            ->assertDontSee('Panah terbaca jelas');
    }
}
