<?php

namespace Tests\Feature;

use App\Models\Adopsi;
use App\Models\Hewan;
use App\Models\Kategori;
use App\Models\User;
use Database\Seeders\HewanSeeder;
use Database\Seeders\HewanTambahanSeeder;
use Database\Seeders\KategoriSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Jalankan: php artisan test --filter=AdopsiTest
 * PERINGATAN: RefreshDatabase menghapus isi database. Jangan jalankan saat .env mengarah ke Supabase/production.
 */
class AdopsiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    private function user(string $role): User
    {
        $u = User::factory()->create();
        $u->assignRole($role);

        if ($role === 'adopter') {
            $u->adopterProfile()->create(self::profilLengkap());
        }

        return $u;
    }

    public static function profilLengkap(): array
    {
        return [
            'nama_lengkap' => 'Adopter Uji', 'no_telepon' => '081234567890', 'tanggal_lahir' => '1995-05-05',
            'pekerjaan' => 'Karyawan', 'alamat' => 'Jl. Mawar No. 1', 'provinsi' => 'Jawa Timur',
            'kabupaten_kota' => 'Bangkalan', 'kecamatan' => 'Bangkalan', 'kode_pos' => '69112',
            'jenis_tempat_tinggal' => 'rumah_sendiri', 'status_kepemilikan' => 'milik_sendiri',
            'jumlah_anggota_keluarga' => 3, 'persetujuan_keluarga' => true, 'pengalaman' => 'pernah',
            'jumlah_hewan_dipelihara' => 1, 'alasan_adopsi' => 'Ingin merawat hewan dengan penuh kasih.',
            'kesiapan_kebutuhan' => 'Siap biaya makanan dan dokter hewan.',
        ];
    }

    private function hewan(string $status = 'tersedia'): Hewan
    {
        $k = Kategori::firstOrCreate(['slug' => 'kucing'], ['nama' => 'Kucing']);

        return Hewan::create([
            'kategori_id' => $k->id, 'nama' => 'Mochi', 'jenis_kelamin' => 'betina',
            'umur_bulan' => 8, 'deskripsi' => 'Kucing manja yang suka tidur di pangkuan.',
            'status' => $status,
        ]);
    }

    private function dataAdopsi(): array
    {
        return [
            'alasan' => 'Saya ingin merawatnya dengan penuh kasih sayang.',
            'tempat_tinggal' => 'rumah_sendiri', 'pengalaman' => 'pernah',
            'jumlah_anggota_keluarga' => 3, 'persetujuan_keluarga' => true,
            'jumlah_hewan_dipelihara' => 1,
            'kesiapan_kebutuhan' => 'Saya menyiapkan tempat aman, biaya rutin, waktu perawatan, dan pemeriksaan kesehatan.',
            'no_telepon' => '081234567890', 'setuju' => '1', 'setuju_syarat' => '1',
        ];
    }

    public function test_tamu_dapat_melihat_beranda_pethaven()
    {
        $this->hewan();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Temukan teman baru')
            ->assertSee('Mochi');
    }

    public function test_tamu_dapat_melihat_detail_hewan_dan_informasi_perawatannya()
    {
        $hewan = $this->hewan();

        $this->get(route('hewan.show', $hewan))
            ->assertOk()
            ->assertSee('Tentang Mochi')
            ->assertSee('Belum vaksin');
    }

    public function test_admin_dapat_melihat_template_deskripsi_iklan()
    {
        $this->actingAs($this->user('admin'))
            ->get(route('admin.hewan.create'))
            ->assertOk()
            ->assertSee('Gunakan format iklan')
            ->assertSee('Keterangan jika tanpa sertifikat')
            ->assertSee('Metode Serah Terima');
    }

    public function test_data_contoh_menyediakan_lebih_banyak_hewan_dengan_foto()
    {
        $this->seed([KategoriSeeder::class, HewanSeeder::class]);

        $this->assertDatabaseHas('hewans', ['nama' => 'Poppy']);
        $this->assertDatabaseHas('hewans', [
            'nama' => 'Poppy',
            'foto_url' => 'https://images.pexels.com/photos/35224529/pexels-photo-35224529.jpeg',
        ]);
    }

    public function test_seeded_animals_use_a_different_photo_for_each_listing(): void
    {
        $this->seed([KategoriSeeder::class, HewanSeeder::class, HewanTambahanSeeder::class]);

        $totalFoto = Hewan::whereNotNull('foto_url')->count();
        $fotoUnik = Hewan::whereNotNull('foto_url')->distinct()->count('foto_url');

        $this->assertSame(50, $totalFoto);
        $this->assertSame($totalFoto, $fotoUnik);
    }

    public function test_01_tamu_bisa_melihat_daftar_hewan()
    {
        $this->hewan();
        $this->get('/hewan')->assertOk()->assertSee('Mochi');
    }

    public function test_02_tamu_ke_halaman_admin_diarahkan_ke_login()
    {
        $this->get('/admin/hewan')->assertRedirect('/login');
    }

    public function test_03_adopter_tidak_boleh_membuka_halaman_admin()
    {
        $this->actingAs($this->user('adopter'))->get('/admin/hewan')->assertForbidden();
    }

    public function test_adopter_sees_only_their_own_application_history()
    {
        $h = $this->hewan();
        $hewanLain = $this->hewan();
        $hewanLain->update(['nama' => 'Bello']);
        $u = $this->user('adopter');
        $adopterLain = $this->user('adopter');
        Adopsi::create($this->dataAdopsi() + [
            'user_id' => $u->id,
            'hewan_id' => $h->id,
            'status' => 'menunggu',
        ]);
        Adopsi::create($this->dataAdopsi() + [
            'user_id' => $adopterLain->id,
            'hewan_id' => $hewanLain->id,
            'status' => 'menunggu',
        ]);

        $this->actingAs($u)->get(route('adopsi.index'))
            ->assertOk()
            ->assertSee('Mochi')
            ->assertDontSee('Bello');

        $this->get('/dashboard')
            ->assertOk()
            ->assertSee('Riwayat beli/adopsi')
            ->assertDontSee('Pengajuan masuk');
    }

    public function test_07_setujui_menandai_teradopsi_dan_menolak_pengajuan_lain()
    {
        $h = $this->hewan();
        $a1 = $this->user('adopter');
        $a2 = $this->user('adopter');
        $x = Adopsi::create($this->dataAdopsi() + ['user_id' => $a1->id, 'hewan_id' => $h->id, 'status' => 'menunggu']);
        $y = Adopsi::create($this->dataAdopsi() + ['user_id' => $a2->id, 'hewan_id' => $h->id, 'status' => 'menunggu']);

        $this->actingAs($this->user('admin'))->post("/admin/pengajuan/{$x->id}/setujui")->assertSessionHasNoErrors();

        $this->assertSame('teradopsi', $h->fresh()->status);
        $this->assertSame('disetujui', $x->fresh()->status);
        $this->assertSame('ditolak', $y->fresh()->status);
    }

    public function test_customer_cannot_open_removed_staff_routes_and_admin_dashboard_is_forbidden()
    {
        $this->actingAs($this->user('adopter'))->get('/admin/dashboard')->assertForbidden();

        foreach (['/petugas/dashboard', '/petugas/hewan', '/petugas/pengajuan', '/admin/petugas'] as $url) {
            $this->get($url)->assertNotFound();
        }
    }

    public function test_admin_dapat_menyetujui_pengajuan()
    {
        $h = $this->hewan();
        $a = Adopsi::create($this->dataAdopsi() + ['user_id' => $this->user('adopter')->id, 'hewan_id' => $h->id, 'status' => 'menunggu']);

        $this->actingAs($this->user('admin'))->post("/admin/pengajuan/{$a->id}/setujui");

        $this->assertSame('disetujui', $a->fresh()->status);
    }

    public function test_09_pendaftar_baru_otomatis_menjadi_adopter_walau_mengirim_role_admin()
    {
        $this->post('/register', [
            'name' => 'Budi', 'email' => 'budi@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
            'role' => 'admin',
        ]);

        $u = User::where('email', 'budi@example.com')->firstOrFail();
        $this->assertTrue($u->hasRole('adopter'));
        $this->assertFalse($u->hasRole('admin'));
    }

    public function test_10_api_daftar_hewan_publik_dan_tulis_butuh_token()
    {
        $this->hewan();
        $this->getJson('/api/v1/hewan')->assertOk()->assertJsonStructure(['data', 'links', 'meta']);
        $this->postJson('/api/v1/hewan', [])->assertUnauthorized();
    }

    public function test_11_api_login_dan_tambah_hewan_dengan_token_admin()
    {
        $k = Kategori::create(['nama' => 'Kucing', 'slug' => 'kucing']);
        $admin = $this->user('admin');
        $admin->update(['password' => 'password123']);

        $token = $this->postJson('/api/v1/login', ['email' => $admin->email, 'password' => 'password123'])
            ->assertOk()->json('token');

        $this->withToken($token)->postJson('/api/v1/hewan', [
            'kategori_id' => $k->id, 'nama' => 'Leo', 'jenis_kelamin' => 'jantan',
            'umur_bulan' => 12, 'deskripsi' => 'Kucing tenang dan setia kepada pemiliknya.',
        ])->assertCreated();
    }
}
