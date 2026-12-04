<?php

namespace Tests\Feature;

use App\Models\Adopsi;
use App\Models\Hewan;
use App\Models\Kategori;
use App\Models\User;
use App\Notifications\PengajuanBaruNotification;
use Database\Seeders\HewanSeeder;
use Database\Seeders\KategoriSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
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
            'nama_lengkap' => 'Adopter Pengujian',
            'no_telepon' => '081234567890',
            'tanggal_lahir' => '1995-05-05',
            'pekerjaan' => 'Pekerja lepas',
            'alamat' => 'Jl. Mawar No. 1, Bandung',
            'provinsi' => 'Jawa Barat',
            'kabupaten_kota' => 'Bandung',
            'kecamatan' => 'Coblong',
            'kode_pos' => '40132',
            'jenis_tempat_tinggal' => 'rumah_sendiri',
            'status_kepemilikan' => 'milik_sendiri',
            'jumlah_anggota_keluarga' => 2,
            'persetujuan_keluarga' => true,
            'pengalaman' => 'pernah',
            'jumlah_hewan_dipelihara' => 0,
            'alasan_adopsi' => 'Saya ingin memberi rumah yang aman dan penuh kasih.',
            'kesiapan_kebutuhan' => 'Saya siap memenuhi makanan, kesehatan, dan waktu perawatan.',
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
            'no_telepon' => '081234567890', 'setuju' => '1',
            'jumlah_anggota_keluarga' => 2, 'persetujuan_keluarga' => '1',
            'jumlah_hewan_dipelihara' => 0,
            'kesiapan_kebutuhan' => 'Saya siap memenuhi makanan dan pemeriksaan rutin.',
            'setuju_syarat' => '1',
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

    public function test_admin_can_use_the_adoption_profile_description_template()
    {
        $this->actingAs($this->user('admin'))
            ->get(route('admin.hewan.create'))
            ->assertOk()
            ->assertSee('Gunakan format profil')
            ->assertSee('Keterangan jika tanpa sertifikat')
            ->assertSee('Metode serah terima');
    }

    public function test_owner_submitted_animal_applications_are_notified_and_processed_by_staff(): void
    {
        Notification::fake();
        $owner = $this->user('adopter');
        $adopter = $this->user('adopter');
        $petugas = $this->user('petugas');
        $hewan = $this->hewan();
        $hewan->update(['pemilik_id' => $owner->id]);

        $this->actingAs($adopter)
            ->post(route('adopsi.store', $hewan), $this->dataAdopsi())
            ->assertRedirect(route('adopsi.index'));

        $adopsi = Adopsi::firstOrFail();
        $this->assertSame($owner->id, $adopsi->pemilik_id);
        Notification::assertSentTo($owner, PengajuanBaruNotification::class);
        Notification::assertSentTo($petugas, PengajuanBaruNotification::class);

        $this->actingAs($petugas)
            ->post(route('admin.adopsi.setujui', $adopsi))
            ->assertSessionHasNoErrors();

        $this->assertSame(Adopsi::DISETUJUI, $adopsi->fresh()->status);
    }

    public function test_data_contoh_menyediakan_lebih_banyak_hewan_dengan_foto()
    {
        $this->seed([KategoriSeeder::class, HewanSeeder::class]);

        $this->assertDatabaseHas('hewans', ['nama' => 'Poppy']);
        $this->assertDatabaseHas('hewans', [
            'nama' => 'Poppy',
            'foto_url' => 'https://images.unsplash.com/photo-1573865526739-10659fec78a5?auto=format&fit=crop&w=900&q=85',
        ]);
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

    public function test_04_adopter_dapat_mengajukan_adopsi()
    {
        $h = $this->hewan();
        $u = $this->user('adopter');

        $this->actingAs($u)->post("/hewan/{$h->id}/adopsi", $this->dataAdopsi())
            ->assertRedirect(route('adopsi.index'));

        $this->assertDatabaseHas('adopsis', ['user_id' => $u->id, 'hewan_id' => $h->id, 'status' => 'menunggu']);
    }

    public function test_05_pengajuan_ganda_untuk_hewan_sama_ditolak()
    {
        $h = $this->hewan();
        $u = $this->user('adopter');

        $this->actingAs($u)->post("/hewan/{$h->id}/adopsi", $this->dataAdopsi());
        $this->post("/hewan/{$h->id}/adopsi", $this->dataAdopsi());

        $this->assertSame(1, Adopsi::where('user_id', $u->id)->count());
    }

    public function test_admin_dapat_mengajukan_adopsi_dari_katalog()
    {
        $h = $this->hewan();
        $admin = $this->user('admin');
        $this->actingAs($admin)->post("/hewan/{$h->id}/adopsi", $this->dataAdopsi())
            ->assertRedirect(route('adopsi.index'));

        $this->assertDatabaseHas('adopsis', [
            'user_id' => $admin->id,
            'hewan_id' => $h->id,
            'status' => Adopsi::MENUNGGU,
        ]);
    }

    public function test_07_setujui_memulai_proses_seleksi_dan_menolak_pengajuan_lain()
    {
        $h = $this->hewan();
        $a1 = $this->user('adopter');
        $a2 = $this->user('adopter');
        $x = Adopsi::create($this->dataAdopsi() + ['user_id' => $a1->id, 'hewan_id' => $h->id, 'status' => 'menunggu']);
        $y = Adopsi::create($this->dataAdopsi() + ['user_id' => $a2->id, 'hewan_id' => $h->id, 'status' => 'menunggu']);

        $this->actingAs($this->user('admin'))->post("/admin/adopsi/{$x->id}/setujui")->assertSessionHasNoErrors();

        $this->assertSame('dalam_proses_seleksi', $h->fresh()->status);
        $this->assertSame('disetujui', $x->fresh()->status);
        $this->assertSame('ditolak', $y->fresh()->status);
    }

    public function test_08_adopter_tidak_boleh_membatalkan_pengajuan_milik_orang_lain()
    {
        $h = $this->hewan();
        $pemilik = $this->user('adopter');
        $a = Adopsi::create($this->dataAdopsi() + ['user_id' => $pemilik->id, 'hewan_id' => $h->id, 'status' => 'menunggu']);

        $this->actingAs($this->user('adopter'))->delete("/adopsi-saya/{$a->id}")->assertForbidden();
        $this->assertSame('menunggu', $a->fresh()->status);

        $this->actingAs($pemilik)->delete("/adopsi-saya/{$a->id}");
        $this->assertSame('dibatalkan', $a->fresh()->status);
    }

    public function test_12_petugas_boleh_kelola_hewan_dan_pengajuan_tetapi_tidak_kategori_dan_pengguna()
    {
        $petugas = $this->user('petugas');
        $this->actingAs($petugas)->get('/admin/hewan')->assertOk();
        $this->get('/admin/adopsi')->assertOk();
        $this->get('/admin/kategori')->assertForbidden();
        $this->get('/admin/pengguna')->assertForbidden();
    }

    public function test_13_petugas_dapat_menyetujui_pengajuan()
    {
        $h = $this->hewan();
        $a = Adopsi::create($this->dataAdopsi() + ['user_id' => $this->user('adopter')->id, 'hewan_id' => $h->id, 'status' => 'menunggu']);

        $this->actingAs($this->user('petugas'))->post("/admin/adopsi/{$a->id}/setujui");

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
