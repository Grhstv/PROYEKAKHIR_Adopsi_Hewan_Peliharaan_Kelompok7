<?php

namespace Tests\Feature;

use App\Models\Hewan;
use App\Models\Kategori;
use App\Models\PengajuanPenjual;
use App\Models\User;
use App\Notifications\PengajuanPenjualBaruNotification;
use App\Notifications\StatusPengajuanPenjualNotification;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SellerApplicationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    private function user(string $role = 'adopter', bool $profile = false, ?string $birthday = null): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        if ($role === 'penjual') {
            $user->assignRole('adopter');
        }

        if ($profile) {
            $data = AdopsiTest::profilLengkap();
            $data['tanggal_lahir'] = $birthday ?? '1995-05-05';
            $data['foto_lingkungan'] = 'adopter-lingkungan/sample.jpg';
            $user->adopterProfile()->create($data);
        }

        return $user;
    }

    private function applicationData(): array
    {
        return [
            'alasan' => 'Saya ingin membantu pemilik hewan menyalurkan hewan ke rumah yang bertanggung jawab.',
            'pengalaman' => 'Saya sudah merawat kucing dan kelinci selama beberapa tahun dengan pemeriksaan rutin.',
            'rencana_perawatan' => 'Setiap hewan akan tinggal di ruang aman, mendapat makanan sesuai kebutuhan, pemeriksaan rutin, dan proses penyerahan langsung.',
            'jumlah_hewan' => 2,
            'persetujuan_pemilik' => '1',
            'setuju_syarat' => '1',
        ];
    }

    private function listingData(array $overrides = []): array
    {
        $kategori = Kategori::firstOrCreate(['slug' => 'anjing'], ['nama' => 'Anjing']);

        return array_merge([
            'kategori_id' => $kategori->id,
            'nama' => 'Bello',
            'ras' => 'Anjing kampung',
            'jenis_kelamin' => 'jantan',
            'umur_bulan' => 14,
            'warna' => 'Cokelat',
            'deskripsi' => 'Anjing aktif dan ramah, terbiasa berinteraksi dengan keluarga.',
            'kesehatan' => 'Sehat dan sudah diperiksa dokter hewan.',
            'tipe_iklan' => Hewan::BERBAYAR,
            'harga' => 350000,
            'lokasi' => 'Bandung',
            'kontak_wa' => '081234567890',
            'foto' => UploadedFile::fake()->createWithContent(
                'bello.png',
                base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=', true),
            ),
        ], $overrides);
    }

    public function test_unapproved_adopter_cannot_open_or_create_seller_listings(): void
    {
        $adopter = $this->user();
        $data = $this->listingData();

        $this->actingAs($adopter)
            ->get(route('penjual.hewan.index'))
            ->assertForbidden();

        $this->post(route('penjual.hewan.store'), $data)
            ->assertForbidden();

        $this->assertDatabaseCount('hewans', 0);
    }

    public function test_seller_application_requires_a_complete_profile_and_environment_photo(): void
    {
        $adopter = $this->user();

        $this->actingAs($adopter)
            ->post(route('penjual.permohonan.store'), $this->applicationData())
            ->assertRedirect(route('adopter.profile.edit'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('pengajuan_penjuals', 0);
    }

    public function test_seller_application_does_not_ask_for_an_animal_type(): void
    {
        $adopter = $this->user(profile: true);

        $this->actingAs($adopter)
            ->get(route('penjual.permohonan.index'))
            ->assertOk()
            ->assertSee('berbagai jenis hewan')
            ->assertDontSee('Jenis hewan yang akan ditawarkan')
            ->assertDontSee('name="jenis_hewan"', false);
    }

    public function test_seller_application_rejects_applicants_under_eighteen(): void
    {
        $adopter = $this->user(profile: true, birthday: '2010-05-05');

        $this->actingAs($adopter)
            ->from(route('penjual.permohonan.index'))
            ->post(route('penjual.permohonan.store'), $this->applicationData())
            ->assertRedirect(route('penjual.permohonan.index'))
            ->assertSessionHasErrors('tanggal_lahir');

        $this->assertDatabaseCount('pengajuan_penjuals', 0);
    }

    public function test_complete_application_is_saved_notifies_admin_and_prevents_duplicate_pending_requests(): void
    {
        $admin = $this->user('admin');
        $adopter = $this->user(profile: true);
        Notification::fake();

        $this->actingAs($adopter)
            ->post(route('penjual.permohonan.store'), $this->applicationData() + [
                'jenis_hewan' => 'Kucing saja',
            ])
            ->assertRedirect(route('penjual.permohonan.index'))
            ->assertSessionHas('success');

        $application = PengajuanPenjual::firstOrFail();
        $this->assertDatabaseHas('pengajuan_penjuals', [
            'id' => $application->id,
            'user_id' => $adopter->id,
            'status' => PengajuanPenjual::MENUNGGU,
            'jenis_hewan' => 'Semua jenis hewan',
            'jumlah_hewan' => 2,
            'konfirmasi_pemilik' => 1,
            'terms_accepted_at' => $application->terms_accepted_at,
        ]);
        $this->assertStringContainsString('Persyaratan penjual:', $application->terms_snapshot);
        $this->assertFalse($adopter->fresh()->hasRole('penjual'));
        Notification::assertSentTo($admin, PengajuanPenjualBaruNotification::class);

        $this->actingAs($adopter)
            ->post(route('penjual.permohonan.store'), $this->applicationData())
            ->assertRedirect(route('penjual.permohonan.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('pengajuan_penjuals', 1);
    }

    public function test_admin_approval_activates_seller_who_can_publish_a_listing_without_another_review(): void
    {
        Storage::fake('public');
        Notification::fake();
        $admin = $this->user('admin');
        $adopter = $this->user(profile: true);

        $this->actingAs($adopter)->post(route('penjual.permohonan.store'), $this->applicationData());
        $application = PengajuanPenjual::firstOrFail();

        $this->actingAs($this->user())
            ->get(route('admin.pengajuan-penjual.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.pengajuan-penjual.show', $application))
            ->assertOk()
            ->assertSee('Rencana perawatan dan penyerahan');

        $this->actingAs($admin)
            ->post(route('admin.pengajuan-penjual.setujui', $application), ['catatan_admin' => 'Profil dan komitmen perawatan telah diperiksa.'])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertTrue($adopter->fresh()->hasRole('penjual'));
        $this->assertSame(PengajuanPenjual::DISETUJUI, $application->fresh()->status);
        Notification::assertSentTo($adopter, StatusPengajuanPenjualNotification::class);

        $this->actingAs($adopter->fresh())
            ->post(route('penjual.hewan.store'), $this->listingData([
                'pemilik_id' => $admin->id,
                'status' => Hewan::TERADOPSI,
            ]))
            ->assertRedirect(route('penjual.hewan.index'))
            ->assertSessionHas('success');

        $listing = Hewan::firstOrFail();
        $this->assertDatabaseHas('hewans', [
            'id' => $listing->id,
            'pemilik_id' => $adopter->id,
            'status' => Hewan::TERSEDIA,
            'tipe_iklan' => Hewan::BERBAYAR,
            'harga' => 350000,
        ]);
        Storage::disk('public')->assertExists($listing->foto);

        $this->actingAs($admin)
            ->post(route('admin.pengajuan-penjual.setujui', $application))
            ->assertSessionHas('error');

        $this->assertSame(PengajuanPenjual::DISETUJUI, $application->fresh()->status);
    }

    public function test_rejection_requires_an_explanation_and_does_not_grant_seller_access(): void
    {
        Notification::fake();
        $admin = $this->user('admin');
        $adopter = $this->user(profile: true);
        $this->actingAs($adopter)->post(route('penjual.permohonan.store'), $this->applicationData());
        $application = PengajuanPenjual::firstOrFail();

        $this->actingAs($admin)
            ->from(route('admin.pengajuan-penjual.show', $application))
            ->post(route('admin.pengajuan-penjual.tolak', $application), ['catatan_admin' => 'Belum cukup.'])
            ->assertRedirect(route('admin.pengajuan-penjual.show', $application))
            ->assertSessionHasErrors('catatan_admin');

        $this->assertSame(PengajuanPenjual::MENUNGGU, $application->fresh()->status);

        $this->post(route('admin.pengajuan-penjual.tolak', $application), [
            'catatan_admin' => 'Mohon lengkapi bukti kesiapan lingkungan sebelum mengajukan kembali.',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame(PengajuanPenjual::DITOLAK, $application->fresh()->status);
        $this->assertFalse($adopter->fresh()->hasRole('penjual'));
        Notification::assertSentTo($adopter, StatusPengajuanPenjualNotification::class);

        $this->actingAs($adopter)
            ->get(route('penjual.permohonan.index'))
            ->assertOk()
            ->assertSee('Mohon lengkapi bukti kesiapan lingkungan');
    }

    public function test_seller_cannot_edit_or_delete_another_sellers_listing(): void
    {
        $owner = $this->user('penjual');
        $otherSeller = $this->user('penjual');
        $kategori = Kategori::firstOrCreate(['slug' => 'kucing'], ['nama' => 'Kucing']);
        $listing = $owner->hewans()->create([
            'kategori_id' => $kategori->id,
            'nama' => 'Mimi',
            'jenis_kelamin' => 'betina',
            'umur_bulan' => 8,
            'deskripsi' => 'Kucing ramah yang sedang mencari rumah yang aman.',
            'foto' => 'hewan/penjual/mimi.jpg',
        ]);

        $this->actingAs($otherSeller)
            ->get(route('penjual.hewan.edit', $listing))
            ->assertNotFound();

        $this->put(route('penjual.hewan.update', $listing), $this->listingData())
            ->assertNotFound();

        $this->delete(route('penjual.hewan.destroy', $listing))
            ->assertNotFound();

        $this->assertModelExists($listing);
    }
}
