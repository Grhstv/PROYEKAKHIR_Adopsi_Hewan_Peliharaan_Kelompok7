<?php

namespace Tests\Feature;

use App\Models\Adopsi;
use App\Models\Hewan;
use App\Models\HewanMutation;
use App\Models\Kategori;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    private function user(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    private function adoption(User $user, string $animalName): Adopsi
    {
        $kategori = Kategori::firstOrCreate(['slug' => 'kucing'], ['nama' => 'Kucing']);
        $hewan = Hewan::create([
            'kategori_id' => $kategori->id,
            'nama' => $animalName,
            'jenis_kelamin' => 'betina',
            'umur_bulan' => 8,
            'deskripsi' => 'Hewan untuk pengujian laporan.',
            'status' => Hewan::TERSEDIA,
        ]);

        return Adopsi::create([
            'user_id' => $user->id,
            'hewan_id' => $hewan->id,
            'alasan' => 'Ingin merawat hewan.',
            'tempat_tinggal' => 'rumah_sendiri',
            'pengalaman' => 'pernah',
            'no_telepon' => '081234567890',
            'status' => Adopsi::MENUNGGU,
        ]);
    }

    public function test_guest_is_redirected_from_admin_report_page(): void
    {
        $this->get(route('admin.laporan.index'))->assertRedirect(route('login'));
    }

    public function test_admin_can_open_report(): void
    {
        $adopter = $this->user('adopter');
        $this->adoption($adopter, 'Mochi');

        $this->actingAs($this->user('admin'))
            ->get(route('admin.laporan.index'))
            ->assertOk()
            ->assertSee('Laporan Pengajuan Adopsi')
            ->assertSee('Cetak / Simpan PDF')
            ->assertSee('Mochi');
    }

    public function test_adopter_cannot_open_admin_report(): void
    {
        $this->actingAs($this->user('adopter'))
            ->get(route('admin.laporan.index'))
            ->assertForbidden();
    }

    public function test_customer_and_removed_staff_report_pages_are_unavailable(): void
    {
        $this->actingAs($this->user('adopter'))
            ->get('/laporan-saya')
            ->assertNotFound();

        $this->actingAs($this->user('adopter'))
            ->get('/petugas/laporan')
            ->assertNotFound();
    }

    public function test_admin_report_shows_animal_inventory_and_mutations(): void
    {
        $admin = $this->user('admin');
        $hewan = $this->adoption($this->user('adopter'), 'Milo');
        HewanMutation::create([
            'hewan_id' => $hewan->hewan_id,
            'nama_hewan' => 'Milo',
            'jenis' => HewanMutation::DITAMBAHKAN,
            'user_id' => $admin->id,
            'keterangan' => 'Hewan ditambahkan untuk pengujian.',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.laporan.index'))
            ->assertOk()
            ->assertSee('Ringkasan Semua Hewan')
            ->assertSee('Riwayat Bertambah dan Berkurang Hewan')
            ->assertSee('Bertambah')
            ->assertSee('Milo');
    }
}
