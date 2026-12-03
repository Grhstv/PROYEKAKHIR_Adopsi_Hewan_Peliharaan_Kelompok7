<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Adopsi;
use App\Models\AdopsiEvaluasi;
use App\Models\Hewan;
use App\Models\Kategori;
use App\Models\PenitipanHewan;
use App\Models\TermsAndCondition;
use App\Models\User;
use App\Notifications\PengajuanBaruNotification;
use App\Notifications\PenitipanBaruNotification;
use App\Notifications\StatusPengajuanNotification;
use App\Notifications\StatusPenitipanNotification;
use App\Services\LaporanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PengembanganPetHavenTest extends TestCase
{
    use RefreshDatabase;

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
            'pengalaman' => 'pernah', 'no_telepon' => '081234567890', 'setuju' => '1', 'setuju_syarat' => '1',
            'jumlah_anggota_keluarga' => 2, 'persetujuan_keluarga' => '1',
            'jumlah_hewan_dipelihara' => 0,
            'kesiapan_kebutuhan' => 'Saya siap memenuhi makanan dan pemeriksaan rutin.',
        ];
    }

    /* ----- Dashboard & hak akses ----- */

    public function test_dashboard_admin_dan_petugas_berbeda(): void
    {
        $this->actingAs($this->user('admin'))->get('/admin/dashboard')->assertOk()->assertSee('Dashboard Admin')->assertSee('Total petugas');
        $this->actingAs($this->user('petugas'))->get('/petugas/dashboard')->assertOk()->assertSee('Dashboard Petugas')->assertSee('Menunggu verifikasi');
    }

    public function test_admin_tidak_masuk_area_petugas_dan_sebaliknya(): void
    {
        $this->actingAs($this->user('admin'))->get('/petugas/dashboard')->assertForbidden();
        $this->actingAs($this->user('adopter'))->get('/petugas/dashboard')->assertForbidden();
        $this->actingAs($this->user('adopter'))->get('/admin/dashboard')->assertForbidden();
    }

    public function test_petugas_tidak_dapat_menghapus_hewan_tetapi_admin_bisa(): void
    {
        $h = $this->hewan();
        $this->actingAs($this->user('petugas'))->delete("/petugas/hewan/{$h->id}")->assertForbidden();
        $this->assertDatabaseHas('hewans', ['id' => $h->id]);

        $this->actingAs($this->user('admin'))->delete("/admin/hewan/{$h->id}")->assertRedirect();
        $this->assertDatabaseMissing('hewans', ['id' => $h->id]);
    }

    public function test_admin_mengelola_akun_petugas_dan_petugas_tidak_bisa(): void
    {
        $admin = $this->user('admin');
        $this->actingAs($admin)->post('/admin/petugas', [
            'name' => 'Petugas Baru', 'email' => 'baru@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertRedirect('/admin/petugas');
        $this->assertTrue(User::where('email', 'baru@example.com')->first()->hasRole('petugas'));

        $this->actingAs($this->user('petugas'))->get('/admin/petugas')->assertForbidden();
    }

    public function test_petugas_melihat_detail_adopter_tanpa_tanggal_lahir(): void
    {
        $adopter = $this->user('adopter');

        $this->actingAs($this->user('petugas'))->get("/petugas/adopter/{$adopter->id}")
            ->assertOk()->assertSee('Jl. Mawar No. 1')->assertDontSee('05/05/1995');

        $this->actingAs($this->user('admin'))->get("/admin/adopter/{$adopter->id}")
            ->assertOk()->assertSee('05/05/1995');
    }

    /* ----- Profil adopter ----- */

    public function test_adopter_wajib_melengkapi_profil_sebelum_mengajukan(): void
    {
        $h = $this->hewan();
        $u = $this->user('adopter', false);

        $this->actingAs($u)->get("/hewan/{$h->id}/adopsi")->assertRedirect(route('adopter.profile.edit'));
        $this->post("/hewan/{$h->id}/adopsi", $this->formAdopsi())->assertRedirect(route('adopter.profile.edit'));
        $this->assertDatabaseCount('adopsis', 0);
    }

    public function test_adopter_menyimpan_profil_dengan_validasi(): void
    {
        Storage::fake('local');
        $u = $this->user('adopter', false);

        $this->actingAs($u)->put('/adopter/profil', ['nama_lengkap' => 'A'])->assertSessionHasErrors(['nama_lengkap', 'kode_pos', 'alasan_adopsi']);

        $data = AdopsiTest::profilLengkap() + ['foto_lingkungan' => UploadedFile::fake()->image('rumah.jpg')];
        $data['persetujuan_keluarga'] = '1';
        $this->put('/adopter/profil', $data)->assertSessionHasNoErrors()->assertRedirect(route('adopter.profile.show'));

        $profil = $u->fresh()->adopterProfile;
        $this->assertTrue($profil->isComplete());
        Storage::disk('local')->assertExists($profil->foto_lingkungan);

        // Foto privat: pemilik & staf boleh, adopter lain tidak
        $this->get("/adopter/profil/{$profil->id}/foto")->assertOk();
        $this->actingAs($this->user('petugas'))->get("/adopter/profil/{$profil->id}/foto")->assertOk();
        $this->actingAs($this->user('adopter'))->get("/adopter/profil/{$profil->id}/foto")->assertNotFound();
    }

    /* ----- Syarat & ketentuan pada pengajuan ----- */

    public function test_form_menampilkan_syarat_dan_pengajuan_menyimpan_versi_serta_snapshot(): void
    {
        Notification::fake();
        TermsAndCondition::create(['key' => 'general', 'content' => 'ISI KETENTUAN UJI', 'version' => 3]);
        $h = $this->hewan();
        $u = $this->user('adopter');

        $this->actingAs($u)->get("/hewan/{$h->id}/adopsi")->assertOk()->assertSee('ISI KETENTUAN UJI')->assertSee('Versi 3');

        $this->post("/hewan/{$h->id}/adopsi", $this->formAdopsi())->assertRedirect(route('adopsi.index'));

        $a = Adopsi::firstOrFail();
        $this->assertTrue($a->terms_accepted);
        $this->assertSame(3, $a->terms_version);
        $this->assertSame('ISI KETENTUAN UJI', $a->terms_snapshot);
        $this->assertNotNull($a->terms_accepted_at);

        // Perubahan ketentuan tidak mengubah snapshot lama
        $this->actingAs($this->user('admin'))->put('/admin/syarat-ketentuan', ['content' => 'ISI BARU'])->assertRedirect();
        $this->assertSame(4, TermsAndCondition::first()->version);
        $this->assertSame('ISI KETENTUAN UJI', $a->fresh()->terms_snapshot);
    }

    public function test_backend_menolak_pengajuan_tanpa_persetujuan(): void
    {
        $h = $this->hewan();
        $this->actingAs($this->user('adopter'));

        $this->post("/hewan/{$h->id}/adopsi", $this->formAdopsi(['setuju_syarat' => '']))->assertSessionHasErrors('setuju_syarat');
        $this->post("/hewan/{$h->id}/adopsi", $this->formAdopsi(['setuju' => '']))->assertSessionHasErrors('setuju');
        $this->assertDatabaseCount('adopsis', 0);
    }

    /* ----- Notifikasi, aktivitas, evaluasi ----- */

    public function test_notifikasi_pengajuan_dan_keputusan_serta_evaluasi_terjadwal(): void
    {
        Notification::fake();
        $h = $this->hewan();
        $adopter = $this->user('adopter');
        $petugas = $this->user('petugas');

        $this->actingAs($adopter)->post("/hewan/{$h->id}/adopsi", $this->formAdopsi());
        Notification::assertSentTo($petugas, PengajuanBaruNotification::class);

        $a = Adopsi::firstOrFail();
        $this->actingAs($petugas)->post("/petugas/pengajuan/{$a->id}/setujui", ['catatan' => 'Silakan datang'])->assertSessionHasNoErrors();

        Notification::assertSentTo($adopter, StatusPengajuanNotification::class);
        $this->assertSame($petugas->id, $a->fresh()->diproses_oleh);
        $this->assertSame(2, AdopsiEvaluasi::where('adopsi_id', $a->id)->count());
        $this->assertDatabaseHas('activity_logs', ['aksi' => 'pengajuan.status', 'user_id' => $petugas->id]);
    }

    public function test_alur_evaluasi_adopter_dan_petugas(): void
    {
        $h = $this->hewan();
        $adopter = $this->user('adopter');
        $a = Adopsi::create($this->formAdopsi() + ['user_id' => $adopter->id, 'hewan_id' => $h->id, 'status' => 'disetujui']);
        $e = AdopsiEvaluasi::create(['adopsi_id' => $a->id, 'urutan' => 1, 'jadwal_at' => now()->addDays(14)->toDateString()]);

        $this->actingAs($this->user('adopter'))->patch("/evaluasi-saya/{$e->id}", ['laporan_adopter' => 'Sehat dan aktif sekali'])->assertForbidden();

        $this->actingAs($adopter)->patch("/evaluasi-saya/{$e->id}", ['laporan_adopter' => 'Sehat dan aktif sekali'])->assertSessionHasNoErrors();
        $this->assertSame('menunggu_petugas', $e->fresh()->status);

        $this->actingAs($this->user('petugas'))->patch("/petugas/evaluasi/{$e->id}", ['status' => 'selesai', 'catatan_petugas' => 'Aman'])->assertSessionHasNoErrors();
        $this->assertSame('selesai', $e->fresh()->status);
    }

    public function test_login_dicatat_dan_riwayat_aktivitas_hanya_admin(): void
    {
        $admin = $this->user('admin');
        $this->actingAs($admin);
        ActivityLog::catat('hewan.tambah', 'Uji aktivitas');

        $this->get('/admin/aktivitas')->assertOk()->assertSee('Uji aktivitas');
        $this->actingAs($this->user('petugas'))->get('/admin/aktivitas')->assertForbidden();
    }

    /* ----- Galeri ----- */

    public function test_galeri_foto_validasi_dan_unggah(): void
    {
        Storage::fake('public');
        $h = $this->hewan();
        $this->actingAs($this->user('petugas'));

        $this->post("/petugas/hewan/{$h->id}/galeri", ['galeri' => [UploadedFile::fake()->create('x.pdf', 10, 'application/pdf')]])->assertSessionHasErrors('galeri.0');
        $this->post("/petugas/hewan/{$h->id}/galeri", ['galeri' => [UploadedFile::fake()->image('a.jpg'), UploadedFile::fake()->image('b.png')]])->assertSessionHasNoErrors();

        $this->assertSame(2, $h->fotos()->count());
        $this->get("/hewan/{$h->id}")->assertOk()->assertSee('Galeri foto Mochi');

        $foto = $h->fotos()->first();
        $this->delete("/petugas/hewan/{$h->id}/galeri/{$foto->id}")->assertRedirect();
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

        $this->actingAs($adopter)->get("/adopsi-saya/{$a->id}/bukti/pengajuan")->assertOk();
        $this->actingAs($this->user('adopter'))->get("/adopsi-saya/{$a->id}/bukti/pengajuan")->assertForbidden();
        $this->actingAs($this->user('petugas'))->get('/petugas/laporan/pdf/adopter')->assertNotFound();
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

    /* ----- Penitipan hewan oleh adopter ----- */

    private function formTitip(array $ubah = []): array
    {
        return $ubah + [
            'kategori_id' => $this->hewan()->kategori_id, 'nama' => 'Bruno', 'jenis_kelamin' => 'jantan',
            'umur_bulan' => 14, 'deskripsi' => 'Anjing ramah yang suka bermain bersama anak-anak.',
            'alasan_titip' => 'Pindah rumah dan tidak bisa membawanya.', 'setuju' => '1',
            'foto' => UploadedFile::fake()->image('bruno.jpg'),
        ];
    }

    public function test_titip_hewan_tidak_tampil_di_katalog_sebelum_disetujui_petugas(): void
    {
        Storage::fake('public');
        Notification::fake();
        $pemilik = $this->user('adopter');
        $petugas = $this->user('petugas');

        $this->actingAs($pemilik)->post('/titip-hewan', $this->formTitip())->assertRedirect(route('penitipan.index'));
        Notification::assertSentTo($petugas, PenitipanBaruNotification::class);

        $p = PenitipanHewan::firstOrFail();
        $this->assertSame('menunggu', $p->status);
        $this->assertDatabaseMissing('hewans', ['nama' => 'Bruno']);

        $this->actingAs($petugas)->post("/petugas/penitipan/{$p->id}/setujui", ['catatan' => 'Siap'])->assertSessionHasNoErrors();

        $hewan = Hewan::where('nama', 'Bruno')->firstOrFail();
        $this->assertSame('tersedia', $hewan->status);
        $this->assertSame($pemilik->id, $hewan->pemilik_id);
        $this->assertSame('disetujui', $p->fresh()->status);
        $this->assertSame($petugas->id, $p->fresh()->diproses_oleh);
        Notification::assertSentTo($pemilik, StatusPenitipanNotification::class);
        $this->get('/hewan')->assertSee('Bruno');
    }

    public function test_petugas_dapat_menolak_penitipan_dengan_alasan(): void
    {
        Storage::fake('public');
        Notification::fake();
        $pemilik = $this->user('adopter');
        $this->actingAs($pemilik)->post('/titip-hewan', $this->formTitip());
        $p = PenitipanHewan::firstOrFail();

        $petugas = $this->user('petugas');
        $this->actingAs($petugas)->post("/petugas/penitipan/{$p->id}/tolak", [])->assertSessionHasErrors('catatan');
        $this->post("/petugas/penitipan/{$p->id}/tolak", ['catatan' => 'Foto tidak jelas'])->assertSessionHasNoErrors();

        $this->assertSame('ditolak', $p->fresh()->status);
        $this->assertDatabaseMissing('hewans', ['nama' => 'Bruno']);
    }

    public function test_hak_akses_penitipan(): void
    {
        $this->actingAs($this->user('adopter'))->get('/petugas/penitipan')->assertForbidden();
        $this->actingAs($this->user('petugas'))->get('/titip-hewan')->assertForbidden();
        $this->actingAs($this->user('petugas'))->get('/petugas/penitipan')->assertOk();
        $this->actingAs($this->user('admin'))->get('/admin/penitipan')->assertOk();
    }

    public function test_titip_hewan_butuh_profil_lengkap_dan_validasi_dan_pembatalan(): void
    {
        Storage::fake('public');
        $this->actingAs($this->user('adopter', false))->get('/titip-hewan/buat')->assertRedirect(route('adopter.profile.edit'));

        $u = $this->user('adopter');
        $this->actingAs($u)->post('/titip-hewan', ['nama' => 'X'])->assertSessionHasErrors(['kategori_id', 'foto', 'setuju', 'alasan_titip']);

        $this->post('/titip-hewan', $this->formTitip());
        $p = PenitipanHewan::firstOrFail();

        $this->actingAs($this->user('adopter'))->delete("/titip-hewan/{$p->id}")->assertForbidden();
        $this->actingAs($u)->delete("/titip-hewan/{$p->id}")->assertRedirect();
        $this->assertSame('dibatalkan', $p->fresh()->status);
    }
}
