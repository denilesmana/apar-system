<?php

namespace Tests\Feature;

use App\Models\FloorLayout;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FloorLayoutTest extends TestCase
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

    public function test_admin_can_upload_replace_and_delete_layout(): void
    {
        Storage::fake('public');
        $admin = $this->user('admin');

        $this->actingAs($admin)->post(route('layouts.store'), [
            'title' => 'Denah Gedung A Lt. 1',
            'building' => 'Gedung A',
            'floor' => '1',
            'image' => UploadedFile::fake()->image('denah.png', 1200, 800),
        ])->assertRedirect();

        $layout = FloorLayout::firstOrFail();
        $this->assertSame($admin->id, $layout->uploaded_by);
        Storage::disk('public')->assertExists($layout->image_path);

        $this->get(route('layouts.index'))->assertOk()->assertSee('Denah Gedung A Lt. 1');
        $this->get(route('layouts.show', $layout))->assertOk()->assertSee('Gedung A');

        $oldPath = $layout->image_path;
        $this->put(route('layouts.update', $layout), [
            'title' => 'Denah Gedung A Lt. 1 (revisi)',
            'building' => 'Gedung A',
            'image' => UploadedFile::fake()->image('baru.jpg'),
        ])->assertRedirect(route('layouts.show', $layout));

        $layout->refresh();
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($layout->image_path);

        // Ubah tanpa gambar baru: gambar lama tetap dipakai.
        $this->put(route('layouts.update', $layout), ['title' => 'Judul saja'])->assertRedirect();
        $this->assertSame('Judul saja', $layout->fresh()->title);
        Storage::disk('public')->assertExists($layout->image_path);

        $this->delete(route('layouts.destroy', $layout))->assertRedirect(route('layouts.index'));
        $this->assertDatabaseCount('floor_layouts', 0);
        Storage::disk('public')->assertMissing($layout->image_path);
    }

    public function test_upload_rejects_non_image_files(): void
    {
        Storage::fake('public');

        $this->actingAs($this->user('admin'))->post(route('layouts.store'), [
            'title' => 'Bukan gambar',
            'image' => UploadedFile::fake()->create('denah.pdf', 100, 'application/pdf'),
        ])->assertSessionHasErrors('image');

        $this->assertDatabaseCount('floor_layouts', 0);
    }
}
