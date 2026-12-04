<?php

namespace Tests\Feature;

use App\Models\Extinguisher;
use App\Models\ExtinguisherType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Alur scan QR oleh tamu: halaman publik -> tombol "Masuk" -> login -> langsung ke APAR hasil scan.
 */
class ScanLoginFlowTest extends TestCase
{
    use RefreshDatabase;

    private function apar(): Extinguisher
    {
        $type = ExtinguisherType::create(['name' => 'Dry Powder ABC']);

        return Extinguisher::create([
            'code' => 'APAR-001',
            'extinguisher_type_id' => $type->id,
            'capacity_kg' => 3,
            'expires_at' => today()->addYear(),
        ]);
    }

    private function user(string $role): User
    {
        return User::create(['name' => ucfirst($role), 'username' => $role, 'password' => 'password', 'role' => $role, 'is_active' => true]);
    }

    public function test_login_button_is_clickable_and_links_to_login(): void
    {
        $apar = $this->apar();

        $html = $this->get(route('scan.show', $apar->qr_token))->assertOk()->getContent();

        // Tombol berupa link ke halaman login.
        $this->assertMatchesRegularExpression('#<a href="'.preg_quote(route('login'), '#').'"[^>]*>.*?Masuk untuk mengisi pengecekan#s', $html);
        // Bar bawah fixed harus punya z-index di atas konten (z-10), kalau tidak tombolnya tertutup & tidak bisa diklik.
        $this->assertMatchesRegularExpression('#class="[^"]*\bfixed inset-x-0 bottom-0 z-20\b#', $html);
    }

    public function test_petugas_goes_straight_to_inspection_form_after_login(): void
    {
        $apar = $this->apar();
        $this->user('petugas');

        $this->get(route('scan.show', $apar->qr_token))->assertOk();
        $this->get(route('login'))->assertOk();

        $this->post(route('login'), ['username' => 'petugas', 'password' => 'password'])
            ->assertRedirect(route('inspections.create', $apar));

        $this->get(route('inspections.create', $apar))->assertOk()->assertSee('APAR-001');
    }

    public function test_viewer_goes_to_apar_detail_after_login(): void
    {
        $apar = $this->apar();
        $this->user('viewer');

        $this->get(route('scan.show', $apar->qr_token))->assertOk();

        $this->post(route('login'), ['username' => 'viewer', 'password' => 'password'])
            ->assertRedirect(route('extinguishers.show', $apar));

        $this->get(route('extinguishers.show', $apar))->assertOk()->assertSee('APAR-001');
    }

    public function test_normal_login_still_goes_to_dashboard(): void
    {
        $this->user('viewer');

        $this->post(route('login'), ['username' => 'viewer', 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
    }
}
