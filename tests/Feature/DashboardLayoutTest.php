<?php

namespace Tests\Feature;

use App\Models\Adopsi;
use App\Models\Hewan;
use App\Models\Kategori;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardLayoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_adopter_dashboard_entry_redirects_to_the_public_homepage(): void
    {
        $adopter = User::factory()->create();
        $adopter->assignRole('adopter');

        $this->actingAs($adopter)
            ->get(route('dashboard'))
            ->assertRedirect(route('home'));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Cari sahabat')
            ->assertDontSee('dashboard-sidebar');
    }

    public function test_seller_dashboard_uses_the_seller_sidebar_and_layout(): void
    {
        $seller = User::factory()->create();
        $seller->assignRole('adopter');
        $seller->assignRole('penjual');

        $this->actingAs($seller)
            ->get(route('penjual.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Penjual')
            ->assertSee('Iklan Hewan')
            ->assertSee('Pengajuan Adopsi');
    }

    public function test_admin_sidebar_shows_pending_adoptions_without_the_public_search_link(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $adopter = User::factory()->create();
        $adopter->assignRole('adopter');
        $hewan = $this->createHewan();

        Adopsi::create([
            'user_id' => $adopter->id,
            'hewan_id' => $hewan->id,
            'alasan' => 'Saya siap merawat hewan ini.',
            'tempat_tinggal' => 'rumah_sendiri',
            'pengalaman' => 'pernah',
            'no_telepon' => '081234567890',
            'status' => Adopsi::MENUNGGU,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.adopsi.index'))
            ->assertOk()
            ->assertSee('aria-label="1 pengajuan menunggu verifikasi"', false)
            ->assertDontSee('Cari Sahabat');
    }

    public function test_public_animal_catalog_keeps_the_public_navigation(): void
    {
        $this->get(route('hewan.index'))
            ->assertOk()
            ->assertSee('Cari sahabat')
            ->assertDontSee('dashboard-sidebar');
    }

    private function createHewan(): Hewan
    {
        $kategori = Kategori::firstOrCreate(['slug' => 'anjing'], ['nama' => 'Anjing']);

        return Hewan::create([
            'kategori_id' => $kategori->id,
            'nama' => 'Bumi',
            'jenis_kelamin' => 'jantan',
            'umur_bulan' => 12,
            'deskripsi' => 'Anjing ramah yang membutuhkan rumah penuh kasih.',
            'status' => Hewan::TERSEDIA,
        ]);
    }
}
