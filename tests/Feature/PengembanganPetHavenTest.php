<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Adopsi;
use App\Models\AdopsiEvaluasi;
use App\Models\Hewan;
use App\Models\Kategori;
use App\Models\PenitipanHewan;
use App\Models\User;
use App\Notifications\StatusPengajuanNotification;
use App\Notifications\StatusPenitipanNotification;
use App\Services\LaporanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PengembanganPetHavenTest extends TestCase
{
    use RefreshDatabase;

    private function pngUpload(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $name,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=', true),
        );
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    private function user(string $role, bool $profil = true): User
    {
        $u = User::factory()->create();
        $u->assignRole($role);
        if ($role === 'adopter' && $profil) {
            $u->adopterProfile()->create(AdopsiTest::profilLengkap());
        }

        return $u;
    }

    private function hewan(): Hewan
    {
        $k = Kategori::firstOrCreate(['slug' => 'kucing'], ['nama' => 'Kucing']);

        return Hewan::create([
            'kategori_id' => $k->id, 'nama' => 'Mochi', 'jenis_kelamin' => 'betina',
            'umur_bulan' => 8, 'deskripsi' => 'Kucing manja yang suka tidur di pangkuan.', 'status' => 'tersedia',
        ]);
    }

    private function formAdopsi(array $ubah = []): array
    {
        return $ubah + [
            'alasan' => 'Saya ingin merawatnya dengan penuh kasih sayang.', 'tempat_tinggal' => 'rumah_sendiri',
            'pengalaman' => 'pernah', 'jumlah_anggota_keluarga' => 3, 'persetujuan_keluarga' => true,
            'jumlah_hewan_dipelihara' => 1,
            'kesiapan_kebutuhan' => 'Saya menyiapkan tempat aman, biaya rutin, waktu perawatan, dan pemeriksaan kesehatan.',
            'no_telepon' => '081234567890', 'setuju' => '1', 'setuju_syarat' => '1',
        ];
    }

    private function legacyPenitipan(User $user, array $overrides = []): PenitipanHewan
    {
        $kategori = Kategori::firstOrCreate(['slug' => 'kucing'], ['nama' => 'Kucing']);

        return PenitipanHewan::create(array_replace([
            'user_id' => $user->id,
            'kategori_id' => $kategori->id,
            'nama' => 'Bruno',
            'jenis_kelamin' => 'jantan',
            'umur_bulan' => 14,
            'deskripsi' => 'Anjing ramah yang suka bermain bersama anak-anak.',
            'alasan_titip' => 'Pindah rumah dan tidak bisa membawanya.',
            'tipe_iklan' => 'gratis',
            'lokasi' => 'Bandung, Jawa Barat',
            'kontak_wa' => '081234567890',
        ], $overrides));
    }

    /* ----- Dashboard & hak akses ----- */

    public function test_admin_dashboard_and_management_pages_render_without_errors(): void
    {
        $admin = $this->user('admin');
        $dashboard = $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee('Pemeriksaan akun penjual')
            ->assertSee('Penitipan hewan');

        $this->assertSame(1, substr_count($dashboard->getContent(), 'Pemeriksaan akun penjual'));
        $this->assertStringNotContainsString('Total petugas', $dashboard->getContent());

        foreach ([
            'admin.hewan.index',
            'admin.kategori.index',
            'admin.adopter.index',
            'admin.pengajuan.index',
            'admin.pengajuan-penjual.index',
            'admin.penitipan.index',
            'admin.evaluasi.index',
            'admin.syarat-ketentuan.edit',
            'admin.laporan.index',
            'admin.aktivitas.index',
            'admin.pengguna.index',
            'admin.pengaturan.index',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }
    }

    public function test_customer_dashboard_hides_empty_history_and_owner_inbox(): void
    {
        $this->actingAs($this->user('adopter'))->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Daftar jadi penjual')
            ->assertDontSee('Riwayat beli/adopsi')
            ->assertDontSee('Pengajuan masuk')
            ->assertDontSee('Permohonan penitipan');

        $this->actingAs($this->user('adopter'))->get('/admin/dashboard')->assertForbidden();
    }

    public function test_removed_staff_routes_are_not_found_and_seller_can_open_owner_inbox(): void
    {
        $this->actingAs($this->user('adopter'))->get('/petugas/dashboard')->assertNotFound();
        $this->get('/petugas/hewan')->assertNotFound();
        $this->get('/titip-hewan')->assertNotFound();

        $seller = $this->user('penjual');
        $this->actingAs($seller)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Pengajuan masuk')
            ->assertSee('Iklan saya')
            ->assertDontSee('Daftar jadi penjual');

        $this->get(route('pemilik.pengajuan.index'))->assertOk();
    }

    public function test_admin_cannot_assign_removed_staff_role(): void
    {
        $admin = $this->user('admin');
        $customer = $this->user('adopter');

        $this->actingAs($admin)->get(route('admin.pengguna.index'))
            ->assertOk()
            ->assertDontSee('petugas');

        $this->patch(route('admin.pengguna.role', $customer), ['role' => 'petugas'])
            ->assertSessionHasErrors('role');

        $this->assertTrue($customer->fresh()->hasRole('adopter'));
    }

    public function test_admin_can_search_all_user_accounts_and_change_an_account_role(): void
    {
        $admin = $this->user('admin', false);
        $customer = $this->user('adopter', false);
        $seller = $this->user('penjual', false);

        $this->actingAs($admin)
            ->get(route('admin.pengguna.index'))
            ->assertOk()
            ->assertSee($admin->name)
            ->assertSee($customer->name)
            ->assertSee($seller->name)
            ->assertSee('Kelola semua akun');

        $this->get(route('admin.pengguna.index', ['cari' => $seller->email]))
            ->assertOk()
            ->assertSee($seller->email)
            ->assertDontSee($customer->email);

        $this->patch(route('admin.pengguna.role', $customer), ['role' => 'penjual'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertTrue($customer->fresh()->hasRole('penjual'));
    }

    public function test_admin_can_reset_an_account_password_without_exposing_the_stored_hash(): void
    {
        $admin = $this->user('admin', false);
        $customer = $this->user('adopter', false);
        $newPassword = 'new-password-123';
        DB::table('password_reset_tokens')->insert([
            'email' => $customer->email,
            'token' => 'password-reset-token',
            'created_at' => now(),
        ]);
        $previousRememberToken = $customer->getRememberToken();

        $this->actingAs($admin)
            ->get(route('admin.pengguna.index'))
            ->assertOk()
            ->assertSee('Kata sandi lama tidak dapat dilihat')
            ->assertDontSee($customer->password);

        $this->patch(route('admin.pengguna.password', $customer), [
            'password' => $newPassword,
            'password_confirmation' => 'does-not-match',
        ])->assertSessionHasErrors('password');

        $this->assertTrue(Hash::check('password', $customer->fresh()->password));

        $this->patch(route('admin.pengguna.password', $customer), [
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertTrue(Hash::check($newPassword, $customer->fresh()->password));
        $this->assertNotSame($newPassword, $customer->fresh()->password);
        $this->assertNotSame($previousRememberToken, $customer->fresh()->getRememberToken());
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $customer->email]);
        $this->assertDatabaseHas('activity_logs', [
            'aksi' => 'pengguna.sandi',
            'subject_id' => $customer->id,
        ]);
    }

    public function test_admin_can_delete_another_account_but_not_the_active_account(): void
    {
        $admin = $this->user('admin', false);
        $customer = $this->user('adopter');
        $customer->createToken('test-device');
        DB::table('sessions')->insert([
            'id' => 'deleted-user-session',
            'user_id' => $customer->id,
            'payload' => 'test-session',
            'last_activity' => now()->timestamp,
        ]);
        DB::table('password_reset_tokens')->insert([
            'email' => $customer->email,
            'token' => 'password-reset-token',
            'created_at' => now(),
        ]);
        DB::table('notifications')->insert([
            'id' => '123e4567-e89b-12d3-a456-426614174000',
            'type' => 'test.notification',
            'notifiable_type' => User::class,
            'notifiable_id' => $customer->id,
            'data' => json_encode(['message' => 'test']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.pengguna.destroy', $customer))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('users', ['id' => $customer->id]);
        $this->assertDatabaseMissing('adopter_profiles', ['user_id' => $customer->id]);
        $this->assertDatabaseMissing('personal_access_tokens', ['tokenable_id' => $customer->id]);
        $this->assertDatabaseMissing('sessions', ['id' => 'deleted-user-session']);
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $customer->email]);
        $this->assertDatabaseMissing('notifications', ['notifiable_id' => $customer->id]);
        $this->assertDatabaseHas('activity_logs', [
            'aksi' => 'pengguna.hapus',
            'subject_id' => $customer->id,
        ]);

        $this->delete(route('admin.pengguna.destroy', $admin))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_non_admin_cannot_reset_password_or_delete_an_account(): void
    {
        $customer = $this->user('adopter', false);
        $anotherCustomer = $this->user('adopter', false);

        $this->actingAs($customer)
            ->patch(route('admin.pengguna.password', $anotherCustomer), [
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ])
            ->assertForbidden();

        $this->delete(route('admin.pengguna.destroy', $anotherCustomer))->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $anotherCustomer->id]);
    }

    public function test_only_admin_can_view_another_customer_private_profile_photo(): void
    {
        $adopter = $this->user('adopter');

        $this->actingAs($this->user('admin'))->get("/admin/adopter/{$adopter->id}")
            ->assertOk()->assertSee('05/05/1995');

        $this->actingAs($this->user('adopter'))->get("/admin/adopter/{$adopter->id}")->assertForbidden();
    }

    /* ----- Profil adopter ----- */

    public function test_adopter_menyimpan_profil_dengan_validasi(): void
    {
        Storage::fake('local');
        $u = $this->user('adopter', false);

        $this->actingAs($u)->put('/adopter/profil', ['nama_lengkap' => 'A'])->assertSessionHasErrors(['nama_lengkap', 'kode_pos', 'alasan_adopsi']);

        $data = AdopsiTest::profilLengkap() + ['foto_lingkungan' => $this->pngUpload('rumah.png')];
        $data['persetujuan_keluarga'] = '1';
        $this->put('/adopter/profil', $data)->assertSessionHasNoErrors()->assertRedirect(route('adopter.profile.show'));

        $profil = $u->fresh()->adopterProfile;
        $this->assertTrue($profil->isComplete());
        Storage::disk('local')->assertExists($profil->foto_lingkungan);

        // Foto privat hanya dapat diakses pemilik dan admin.
        $this->get("/adopter/profil/{$profil->id}/foto")->assertOk();
        $this->actingAs($this->user('admin'))->get("/adopter/profil/{$profil->id}/foto")->assertOk();
        $this->actingAs($this->user('adopter'))->get("/adopter/profil/{$profil->id}/foto")->assertNotFound();
    }

    /* ----- Notifikasi, aktivitas, evaluasi ----- */

    public function test_keputusan_pengajuan_lama_mengirim_notifikasi_dan_evaluasi_terjadwal(): void
    {
        Notification::fake();
        $h = $this->hewan();
        $adopter = $this->user('adopter');
        $admin = $this->user('admin');
        $a = Adopsi::create($this->formAdopsi() + [
            'user_id' => $adopter->id,
            'hewan_id' => $h->id,
            'status' => 'menunggu',
        ]);

        $this->actingAs($admin)->post("/admin/pengajuan/{$a->id}/setujui", ['catatan' => 'Silakan datang'])->assertSessionHasNoErrors();

        Notification::assertSentTo($adopter, StatusPengajuanNotification::class);
        $this->assertSame($admin->id, $a->fresh()->diproses_oleh);
        $this->assertSame(2, AdopsiEvaluasi::where('adopsi_id', $a->id)->count());
        $this->assertDatabaseHas('activity_logs', ['aksi' => 'pengajuan.status', 'user_id' => $admin->id]);
    }

    public function test_alur_evaluasi_adopter_dan_admin(): void
    {
        $h = $this->hewan();
        $adopter = $this->user('adopter');
        $a = Adopsi::create($this->formAdopsi() + ['user_id' => $adopter->id, 'hewan_id' => $h->id, 'status' => 'disetujui']);
        $e = AdopsiEvaluasi::create(['adopsi_id' => $a->id, 'urutan' => 1, 'jadwal_at' => now()->addDays(14)->toDateString()]);

        $this->actingAs($this->user('adopter'))->patch("/evaluasi-saya/{$e->id}", ['laporan_adopter' => 'Sehat dan aktif sekali'])->assertForbidden();

        $this->actingAs($adopter)->patch("/evaluasi-saya/{$e->id}", ['laporan_adopter' => 'Sehat dan aktif sekali'])->assertSessionHasNoErrors();
        $this->assertSame(AdopsiEvaluasi::MENUNGGU_ADMIN, $e->fresh()->status);

        $this->actingAs($this->user('admin'))->patch("/admin/evaluasi/{$e->id}", ['status' => 'selesai', 'catatan_admin' => 'Aman'])->assertSessionHasNoErrors();
        $this->assertSame('selesai', $e->fresh()->status);
        $this->assertSame('Aman', $e->fresh()->catatan_petugas);
    }

    public function test_login_dicatat_dan_riwayat_aktivitas_hanya_admin(): void
    {
        $admin = $this->user('admin');
        $this->actingAs($admin);
        ActivityLog::catat('hewan.tambah', 'Uji aktivitas');

        $this->get('/admin/aktivitas')->assertOk()->assertSee('Uji aktivitas');
        $this->actingAs($this->user('adopter'))->get('/admin/aktivitas')->assertForbidden();
    }

    /* ----- Galeri ----- */

    public function test_galeri_foto_validasi_dan_unggah(): void
    {
        Storage::fake('public');
        $h = $this->hewan();
        $this->actingAs($this->user('admin'));

        $this->post("/admin/hewan/{$h->id}/galeri", ['galeri' => [UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')]])->assertSessionHasErrors('galeri.0');
        $this->post("/admin/hewan/{$h->id}/galeri", ['galeri' => [$this->pngUpload('a.png'), $this->pngUpload('b.png')]])->assertSessionHasNoErrors();

        $this->assertSame(2, $h->fotos()->count());
        $this->get("/hewan/{$h->id}")->assertOk()->assertSee('Galeri foto Mochi');

        $foto = $h->fotos()->first();
        $this->delete("/admin/hewan/{$h->id}/galeri/{$foto->id}")->assertRedirect();
        $this->assertSame(1, $h->fotos()->count());
    }

    /* ----- PDF ----- */

    public function test_pdf_f4_laporan_dan_bukti(): void
    {
        if (! class_exists(Pdf::class)) {
            $this->markTestSkipped('barryvdh/laravel-dompdf belum terpasang (composer require barryvdh/laravel-dompdf).');
        }

        $h = $this->hewan();
        $adopter = $this->user('adopter');
        $a = Adopsi::create($this->formAdopsi() + ['user_id' => $adopter->id, 'hewan_id' => $h->id, 'status' => 'disetujui']);

        $res = $this->actingAs($this->user('admin'))->get('/admin/laporan/pdf/adopsi')->assertOk();
        $this->assertStringContainsString('application/pdf', $res->headers->get('content-type'));
        $this->get('/admin/laporan/pdf/hewan')->assertOk();
        $this->get('/admin/laporan/pdf/adopter')->assertOk();
        $this->get('/admin/laporan/pdf/aktivitas')->assertOk();
        $this->get("/admin/pengajuan/{$a->id}/bukti/persetujuan")->assertOk();

        $this->actingAs($adopter)->get("/adopsi-saya/{$a->id}/bukti/pengajuan")->assertNotFound();
        $this->get('/petugas/laporan/pdf/adopter')->assertNotFound();
    }

    public function test_view_pdf_dapat_dirender_tanpa_error(): void
    {
        $h = $this->hewan();
        $a = Adopsi::create($this->formAdopsi() + ['user_id' => $this->user('adopter')->id, 'hewan_id' => $h->id, 'status' => 'disetujui']);
        $a->load(['user.adopterProfile', 'hewan.kategori', 'pemroses']);
        $umum = ['judul' => 'Uji', 'nomor' => 'LAP/UJI/20261128/0001', 'periode' => 'Semua periode', 'dicetakOleh' => 'Admin', 'dicetakPada' => now()];
        $svc = app(LaporanService::class);

        $html = view('pdf.bukti-adopsi', $umum + ['adopsi' => $a, 'tipe' => 'persetujuan'])->render();
        $this->assertStringContainsString($a->nomor, $html);
        $req = new Request;
        foreach (['adopsi' => 'pdf.laporan-adopsi', 'status' => 'pdf.laporan-adopsi', 'adopter' => 'pdf.laporan-adopter', 'hewan' => 'pdf.laporan-hewan', 'aktivitas' => 'pdf.laporan-aktivitas'] as $jenis => $view) {
            $this->assertStringContainsString('PetHaven', view($view, $umum + $svc->data($jenis, $req))->render());
        }
    }

    /* ----- Penitipan legacy khusus admin ----- */

    public function test_admin_approves_legacy_penitipan_and_preserves_listing_data(): void
    {
        Notification::fake();
        $owner = $this->user('adopter');
        $admin = $this->user('admin');
        $penitipan = $this->legacyPenitipan($owner, [
            'tipe_iklan' => 'berbayar',
            'harga' => 1500000,
            'lokasi' => 'Bandung, Jawa Barat',
        ]);
        $this->actingAs($admin)
            ->post(route('admin.penitipan.setujui', $penitipan), ['catatan_admin' => 'Data sudah diperiksa.'])
            ->assertSessionHasNoErrors();

        $hewan = Hewan::where('nama', 'Bruno')->firstOrFail();
        $this->assertSame('berbayar', $hewan->tipe_iklan);
        $this->assertSame(1500000, $hewan->harga);
        $this->assertSame('Bandung, Jawa Barat', $hewan->lokasi);
        $this->assertSame('6281234567890', $hewan->nomor_whatsapp);
        $this->assertSame($owner->id, $hewan->pemilik_id);
        $this->assertSame($admin->id, $penitipan->fresh()->diproses_oleh);
        Notification::assertSentTo($owner, StatusPenitipanNotification::class);
    }

    public function test_admin_rejects_legacy_penitipan_and_customer_cannot_submit_one(): void
    {
        Storage::fake('public');
        Notification::fake();
        $owner = $this->user('adopter');
        $admin = $this->user('admin');
        $foto = $this->pngUpload('bruno.png')->store('penitipan', 'public');
        $penitipan = $this->legacyPenitipan($owner, ['foto' => $foto]);

        $this->actingAs($admin)
            ->post(route('admin.penitipan.tolak', $penitipan), [])
            ->assertSessionHasErrors('catatan_admin');

        $this->post(route('admin.penitipan.tolak', $penitipan), ['catatan_admin' => 'Foto tidak jelas dan perlu diperbarui.'])
            ->assertSessionHasNoErrors();

        $this->assertSame(PenitipanHewan::DITOLAK, $penitipan->fresh()->status);
        $this->assertDatabaseMissing('hewans', ['nama' => 'Bruno']);
        Storage::disk('public')->assertMissing($foto);
        Notification::assertSentTo($owner, StatusPenitipanNotification::class);
    }

    public function test_only_admin_can_open_legacy_penitipan_page(): void
    {
        $this->actingAs($this->user('adopter'))->get('/admin/penitipan')->assertForbidden();
        $this->actingAs($this->user('admin'))->get('/admin/penitipan')->assertOk();

        $this->actingAs($this->user('adopter'))->post('/titip-hewan', [])->assertNotFound();
    }

    public function test_role_seeder_removes_legacy_staff_role_and_preserves_user_as_customer(): void
    {
        $legacyRole = Role::create(['name' => 'petugas', 'guard_name' => 'web']);
        $legacyUser = User::factory()->create();
        $legacyUser->assignRole($legacyRole);

        $this->seed(RolePermissionSeeder::class);

        $this->assertTrue($legacyUser->fresh()->hasRole('adopter'));
        $this->assertDatabaseMissing('roles', ['name' => 'petugas', 'guard_name' => 'web']);
        $this->assertDatabaseMissing('permissions', ['name' => 'menitipkan hewan', 'guard_name' => 'web']);
    }
}
