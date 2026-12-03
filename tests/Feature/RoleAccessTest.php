<?php

namespace Tests\Feature;

use App\Enums\LightType;
use App\Models\EmergencyLight;
use App\Models\FloorLayout;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Matriks hak akses fitur Lampu Darurat dan Denah Layout.
 *
 *                         Admin  Petugas  Viewer
 * Lihat lampu & denah       ✓       ✓        ✓
 * Cek (inspeksi) lampu      ✓       ✓        ✗
 * Tambah/ubah lampu         ✓       ✗        ✗
 * Unggah/ubah/hapus denah   ✓       ✗        ✗
 */
class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private EmergencyLight $light;

    private FloorLayout $layout;

    protected function setUp(): void
    {
        parent::setUp();

        $this->light = EmergencyLight::create(['type' => LightType::Emergency, 'code' => 'EL-001', 'is_active' => true]);
        $this->layout = FloorLayout::create(['title' => 'Denah A', 'image_path' => 'layouts/a.png']);
    }

    private function actingAsRole(string $role): static
    {
        return $this->actingAs(User::create([
            'name' => ucfirst($role),
            'username' => $role,
            'password' => 'password',
            'role' => $role,
            'is_active' => true,
        ]));
    }

    public static function roles(): array
    {
        return [
            'admin' => ['admin', true, true],
            'petugas' => ['petugas', true, false],
            'viewer' => ['viewer', false, false],
        ];
    }

    #[DataProvider('roles')]
    public function test_role_access(string $role, bool $canInspect, bool $canManage): void
    {
        $this->actingAsRole($role);

        // Semua role boleh melihat.
        $this->get(route('lights.index'))->assertOk();
        $this->get(route('lights.show', $this->light))->assertOk();
        $this->get(route('layouts.index'))->assertOk();
        $this->get(route('layouts.show', $this->layout))->assertOk();

        // Inspeksi lampu: admin & petugas.
        $this->get(route('lights.inspections.create', $this->light))->assertStatus($canInspect ? 200 : 403);

        // Kelola data: hanya admin.
        $manage = $canManage ? 200 : 403;
        $this->get(route('lights.create'))->assertStatus($manage);
        $this->get(route('lights.edit', $this->light))->assertStatus($manage);
        $this->get(route('layouts.create'))->assertStatus($manage);
        $this->get(route('layouts.edit', $this->layout))->assertStatus($manage);

        if (! $canManage) {
            $this->post(route('lights.store'), ['type' => 'emergency', 'code' => 'EL-009'])->assertForbidden();
            $this->post(route('layouts.store'), ['title' => 'x'])->assertForbidden();
            $this->delete(route('layouts.destroy', $this->layout))->assertForbidden();
            $this->assertDatabaseHas('floor_layouts', ['id' => $this->layout->id]);
        }

        // Tombol yang tidak boleh dipakai juga tidak ditampilkan.
        $page = $this->get(route('lights.show', $this->light));
        $canInspect ? $page->assertSee('Mulai pengecekan') : $page->assertDontSee('Mulai pengecekan');
        $canManage ? $page->assertSee(route('lights.edit', $this->light)) : $page->assertDontSee(route('lights.edit', $this->light));

        $layoutPage = $this->get(route('layouts.index'));
        $canManage ? $layoutPage->assertSee('Unggah denah') : $layoutPage->assertDontSee('Unggah denah');
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('lights.index'))->assertRedirect(route('login'));
        $this->get(route('layouts.index'))->assertRedirect(route('login'));
    }
}
