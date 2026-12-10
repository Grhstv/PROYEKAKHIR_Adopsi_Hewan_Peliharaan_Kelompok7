<?php

namespace Tests\Feature;

use App\Models\Adopsi;
use App\Models\AdoptionFeeDispute;
use App\Models\Hewan;
use App\Models\Kategori;
use App\Models\RescuerApplication;
use App\Models\User;
use App\Notifications\PengajuanBaruNotification;
use App\Notifications\StatusPengajuanNotification;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PetHavenWorkflowsTest extends TestCase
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
        if ($role === 'adopter') {
            $user->adopterProfile()->create(AdopsiTest::profilLengkap());
        }

        return $user;
    }

    private function hewan(?int $rescuerId = null, int $fee = 0): Hewan
    {
        $kategori = Kategori::firstOrCreate(['slug' => 'anjing'], ['nama' => 'Anjing']);

        return Hewan::create([
            'kategori_id' => $kategori->id,
            'nama' => 'Bumi',
            'jenis_kelamin' => 'jantan',
            'umur_bulan' => 12,
            'deskripsi' => 'Anjing ramah yang membutuhkan rumah penuh kasih.',
            'status' => Hewan::TERSEDIA,
            'rescuer_id' => $rescuerId,
            'adoption_fee' => $fee,
        ]);
    }

    private function adoptionData(): array
    {
        return [
            'alasan' => 'Saya siap merawatnya dengan penuh kasih sayang.',
            'tempat_tinggal' => 'rumah_sendiri',
            'pengalaman' => 'pernah',
            'no_telepon' => '081234567890',
            'jumlah_anggota_keluarga' => 2,
            'persetujuan_keluarga' => '1',
            'jumlah_hewan_dipelihara' => 0,
            'kesiapan_kebutuhan' => 'Saya siap memenuhi makanan dan pemeriksaan rutin.',
            'setuju' => '1',
            'setuju_syarat' => '1',
        ];
    }

    public function test_adoption_runs_through_selection_before_receipt_confirmation(): void
    {
        $hewan = $this->hewan();
        $adopter = $this->user('adopter');

        $this->actingAs($adopter)
            ->post(route('adopsi.store', $hewan), $this->adoptionData())
            ->assertRedirect(route('adopsi.index'));

        $adopsi = Adopsi::firstOrFail();
        $this->assertSame(Hewan::DALAM_PROSES_SELEKSI, $hewan->fresh()->status);
        $this->assertSame(Adopsi::MENUNGGU, $adopsi->status);
        $this->assertNotNull($adopsi->terms_accepted_at);

        $adopsi->update(['status' => Adopsi::DISETUJUI]);
        $this->actingAs($adopter)
            ->post(route('adopsi.confirm-receipt', $adopsi))
            ->assertSessionHasNoErrors();

        $this->assertSame(Hewan::TERADOPSI, $hewan->fresh()->status);
        $this->assertNotNull($adopsi->fresh()->received_at);
    }

    public function test_adoption_application_requires_pet_haven_terms_acceptance(): void
    {
        $hewan = $this->hewan();
        $adopter = $this->user('adopter');
        $data = $this->adoptionData();
        unset($data['setuju_syarat']);

        $this->actingAs($adopter)
            ->post(route('adopsi.store', $hewan), $data)
            ->assertSessionHasErrors('setuju_syarat');

        $this->assertDatabaseCount('adopsis', 0);
    }

    public function test_adopter_can_save_and_remove_a_favorite(): void
    {
        $hewan = $this->hewan();
        $adopter = $this->user('adopter');

        $this->actingAs($adopter)->post(route('favorites.toggle', $hewan));
        $this->assertDatabaseHas('favorites', ['user_id' => $adopter->id, 'hewan_id' => $hewan->id]);

        $this->post(route('favorites.toggle', $hewan));
        $this->assertDatabaseMissing('favorites', ['user_id' => $adopter->id, 'hewan_id' => $hewan->id]);
    }

    public function test_authenticated_adopter_can_open_notifications(): void
    {
        $adopter = $this->user('adopter');

        $this->actingAs($adopter)
            ->get(route('notifikasi.index'))
            ->assertOk()
            ->assertViewIs('notifikasi.index');
    }

    public function test_unmoderated_rescuer_pet_is_not_visible_publicly(): void
    {
        $hewan = $this->hewan();
        $hewan->update(['moderation_status' => 'pending_review']);

        $this->get(route('hewan.index'))->assertDontSee('Bumi');
        $this->get(route('hewan.show', $hewan))->assertNotFound();
        $this->getJson('/api/v1/hewan/'.$hewan->id)->assertNotFound();
    }

    public function test_admin_can_publish_an_announcement_to_the_home_page(): void
    {
        $admin = $this->user('admin');

        $this->actingAs($admin)->post(route('admin.announcements.store'), [
            'title' => 'Hari Adopsi',
            'body' => 'Temui para sahabat di acara komunitas.',
            'publish_now' => '1',
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('announcements', ['title' => 'Hari Adopsi']);
        $this->get(route('home'))->assertOk()->assertSee('Hari Adopsi');
    }

    public function test_admin_can_resolve_a_fee_dispute_and_update_escrow_state(): void
    {
        $adopter = $this->user('adopter');
        $hewan = $this->hewan(fee: 25000);
        $adopsi = Adopsi::create($this->adoptionData() + [
            'user_id' => $adopter->id,
            'hewan_id' => $hewan->id,
            'status' => Adopsi::DISETUJUI,
            'adoption_fee' => 25000,
            'fee_status' => 'paid',
        ]);

        $this->actingAs($adopter)->post(route('adopsi.dispute', $adopsi), [
            'reason' => 'Saya belum menerima konfirmasi penggunaan biaya pengganti.',
        ])->assertSessionHasNoErrors();
        $dispute = AdoptionFeeDispute::firstOrFail();

        $this->actingAs($this->user('admin'))
            ->post(route('admin.adoption-disputes.review', $dispute), [
                'decision' => 'refund',
                'resolution' => 'Pengembalian biaya disetujui setelah pemeriksaan.',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('resolved', $dispute->fresh()->status);
        $this->assertSame('refunded', $adopsi->fresh()->fee_status);
    }

    public function test_admin_approval_is_required_before_rescuer_can_manage_pets(): void
    {
        $rescuer = $this->user('adopter');
        $application = RescuerApplication::create([
            'user_id' => $rescuer->id,
            'account_type' => 'rescuer',
            'ktp_photo_path' => 'private/ktp.jpg',
            'selfie_ktp_path' => 'private/selfie.jpg',
            'animal_location_address' => 'Jalan Sejahtera 1',
            'application_reason' => 'Saya ingin membantu hewan terlantar.',
            'facility_media_path' => 'private/facility.mp4',
            'whatsapp' => '081234567890',
            'accepted_nonprofit_terms' => true,
            'status' => RescuerApplication::PENDING,
        ]);

        $this->actingAs($rescuer)->get(route('rescuer.pets.index'))->assertForbidden();

        $admin = $this->user('admin');
        $this->actingAs($admin)
            ->post(route('admin.rescuers.review', $application), ['decision' => RescuerApplication::APPROVED])
            ->assertSessionHasNoErrors();

        $this->assertTrue($rescuer->fresh()->hasRole('rescuer'));
        $this->assertTrue($rescuer->fresh()->hasRole('adopter'));
        $rescuer->refresh();
        $this->assertSame('dashboard', $rescuer->landingRouteName());
        $this->actingAs($rescuer)->get(route('rescuer.pets.index'))->assertOk();
        $this->actingAs($rescuer)->get(route('favorites.index'))->assertOk();
        $this->actingAs($rescuer)->get(route('adopsi.index'))->assertOk();
        $this->assertFalse($rescuer->can('kelola pengguna'));
        $this->assertFalse($rescuer->can('kelola hewan'));
    }

    public function test_adopter_application_is_reviewed_without_creating_a_new_account(): void
    {
        config([
            'services.supabase_storage.enabled' => true,
            'services.supabase_storage.url' => 'https://supabase.test',
            'services.supabase_storage.bucket' => 'rescuer-private',
            'services.supabase_storage.service_role_key' => 'test-service-role-key',
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'https://supabase.test/storage/v1/object/rescuer-private/*' => Http::response('private document', 200),
        ]);

        $adopter = $this->user('adopter');
        $applicationData = [
            'account_type' => 'rescuer',
            'ktp_photo' => UploadedFile::fake()->image('ktp.jpg'),
            'selfie_ktp' => UploadedFile::fake()->image('selfie.jpg'),
            'animal_location_address' => 'Jalan Sejahtera 1',
            'application_reason' => 'Saya ingin membantu hewan terlantar di sekitar rumah.',
            'facility_media' => UploadedFile::fake()->image('facility.jpg'),
            'whatsapp' => '081234567890',
            'accepted_nonprofit_terms' => '1',
        ];
        $userCount = User::count();

        $incompleteApplicationData = $applicationData;
        unset($incompleteApplicationData['application_reason']);
        $this->actingAs($adopter)
            ->post(route('rescuer.store'), $incompleteApplicationData)
            ->assertSessionHasErrors('application_reason');
        $this->assertDatabaseCount('rescuer_applications', 0);

        $this->actingAs($adopter)
            ->post(route('rescuer.store'), $applicationData)
            ->assertRedirect(route('rescuer.apply'))
            ->assertSessionHasNoErrors();

        $this->assertSame($userCount, User::count());
        $this->assertDatabaseHas('rescuer_applications', [
            'user_id' => $adopter->id,
            'application_reason' => $applicationData['application_reason'],
            'status' => RescuerApplication::PENDING,
        ]);
        $application = RescuerApplication::firstOrFail();
        $this->assertStringStartsWith('rescuer-verifications/', $application->ktp_photo_path);
        Http::assertSentCount(3);
        Http::assertSent(fn (ClientRequest $request): bool => $request->method() === 'POST'
            && $request->hasHeader('apikey', 'test-service-role-key')
            && str_starts_with($request->url(), 'https://supabase.test/storage/v1/object/rescuer-private/rescuer-verifications/'));

        $admin = $this->user('admin');

        $this->actingAs($admin)
            ->get(route('admin.rescuers.index'))
            ->assertOk()
            ->assertSee($adopter->name)
            ->assertSee($adopter->email)
            ->assertSee($applicationData['application_reason'])
            ->assertSee('Detail Pendaftaran')
            ->assertSee('Setujui Pendaftaran')
            ->assertSee('Tolak');

        $this->actingAs($admin)
            ->get(route('admin.rescuers.document', [$application, 'ktp_photo_path']))
            ->assertOk()
            ->assertHeader('Cache-Control', 'no-store, private')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        Http::assertSent(fn (ClientRequest $request): bool => $request->method() === 'GET'
            && str_ends_with($request->url(), '/'.$application->ktp_photo_path));

        $this->post(route('admin.rescuers.review', $application), [
            'decision' => RescuerApplication::REJECTED,
            'rejection_reason' => 'Dokumen perlu dilengkapi.',
        ])->assertSessionHasNoErrors();

        $this->assertSame(RescuerApplication::REJECTED, $application->fresh()->status);
        $this->assertFalse($adopter->fresh()->hasRole('rescuer'));
        $this->actingAs($adopter->fresh())
            ->get(route('rescuer.pets.index'))
            ->assertForbidden();
        $this->actingAs($adopter->fresh())
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard');

        $applicationData['application_reason'] = 'Saya sudah melengkapi persyaratan dan ingin mengajukan kembali.';
        $applicationData['ktp_photo'] = UploadedFile::fake()->image('ktp-baru.jpg');
        $applicationData['selfie_ktp'] = UploadedFile::fake()->image('selfie-baru.jpg');
        $applicationData['facility_media'] = UploadedFile::fake()->image('facility-baru.jpg');

        $this->actingAs($adopter->fresh())
            ->post(route('rescuer.store'), $applicationData)
            ->assertRedirect(route('rescuer.apply'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('rescuer_applications', 1);
        $this->assertDatabaseHas('rescuer_applications', [
            'id' => $application->id,
            'user_id' => $adopter->id,
            'application_reason' => $applicationData['application_reason'],
            'status' => RescuerApplication::PENDING,
        ]);
    }

    public function test_rescuer_application_is_not_saved_when_supabase_storage_rejects_an_upload(): void
    {
        config([
            'services.supabase_storage.enabled' => true,
            'services.supabase_storage.url' => 'https://supabase.test',
            'services.supabase_storage.bucket' => 'rescuer-private',
            'services.supabase_storage.service_role_key' => 'test-service-role-key',
        ]);
        Http::preventStrayRequests();
        Http::fake([
            'https://supabase.test/storage/v1/object/rescuer-private/*' => Http::response(['message' => 'Upload rejected'], 403),
        ]);

        $adopter = $this->user('adopter');

        $this->actingAs($adopter)
            ->post(route('rescuer.store'), [
                'account_type' => 'rescuer',
                'ktp_photo' => UploadedFile::fake()->image('ktp.jpg'),
                'selfie_ktp' => UploadedFile::fake()->image('selfie.jpg'),
                'animal_location_address' => 'Jalan Sejahtera 1',
                'application_reason' => 'Saya ingin membantu hewan terlantar.',
                'facility_media' => UploadedFile::fake()->image('facility.jpg'),
                'whatsapp' => '081234567890',
                'accepted_nonprofit_terms' => '1',
            ])
            ->assertServerError();

        $this->assertDatabaseCount('rescuer_applications', 0);
        Http::assertSentCount(1);
    }

    public function test_rescuer_application_stores_documents_locally_when_supabase_storage_is_disabled(): void
    {
        config(['services.supabase_storage.enabled' => false]);
        Storage::fake('local');
        Http::preventStrayRequests();

        $adopter = $this->user('adopter');
        $applicationData = [
            'account_type' => 'rescuer',
            'ktp_photo' => UploadedFile::fake()->image('ktp.jpg'),
            'selfie_ktp' => UploadedFile::fake()->image('selfie.jpg'),
            'animal_location_address' => 'Jalan Sejahtera 1',
            'application_reason' => 'Saya ingin membantu hewan terlantar.',
            'facility_media' => UploadedFile::fake()->image('facility.jpg'),
            'whatsapp' => '081234567890',
            'accepted_nonprofit_terms' => '1',
        ];

        $this->actingAs($adopter)
            ->post(route('rescuer.store'), $applicationData)
            ->assertRedirect(route('rescuer.apply'))
            ->assertSessionHasNoErrors();

        $application = RescuerApplication::firstOrFail();
        Storage::disk('local')->assertExists($application->ktp_photo_path);
        Http::assertNothingSent();
    }

    public function test_rescuer_pets_need_admin_moderation_before_public_adoption(): void
    {
        $rescuer = $this->user('adopter');
        $rescuer->assignRole('rescuer');
        RescuerApplication::create([
            'user_id' => $rescuer->id,
            'account_type' => 'rescuer',
            'ktp_photo_path' => 'private/ktp.jpg',
            'selfie_ktp_path' => 'private/selfie.jpg',
            'animal_location_address' => 'Jalan Sejahtera 1',
            'application_reason' => 'Membantu hewan terlantar.',
            'facility_media_path' => 'private/facility.mp4',
            'whatsapp' => '081234567890',
            'accepted_nonprofit_terms' => true,
            'status' => RescuerApplication::APPROVED,
        ]);
        $kategori = Kategori::firstOrCreate(['slug' => 'anjing'], ['nama' => 'Anjing']);
        $petData = [
            'kategori_id' => $kategori->id,
            'nama' => 'Luna Menunggu',
            'jenis_kelamin' => 'betina',
            'umur_bulan' => 18,
            'deskripsi' => 'Anjing ramah yang mencari keluarga.',
            'kesehatan' => 'Sehat dan sudah diperiksa dokter.',
            'karakter' => 'Ramah',
            'adoption_fee' => 0,
            'not_protected' => '1',
        ];

        $this->actingAs($rescuer)
            ->post(route('rescuer.pets.store'), $petData)
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $pendingPet = Hewan::where('rescuer_id', $rescuer->id)->firstOrFail();
        $this->assertSame('pending_review', $pendingPet->moderation_status);
        $this->get(route('hewan.index'))->assertDontSee('Luna Menunggu');

        $admin = $this->user('admin');
        $this->actingAs($admin)
            ->get(route('admin.hewan.index', ['moderasi' => 'pending_review']))
            ->assertOk()
            ->assertSee('Luna Menunggu')
            ->assertSee($rescuer->name)
            ->assertDontSee('+ Tambah Hewan');

        $this->post(route('admin.hewan.moderate', $pendingPet), ['decision' => 'approved'])
            ->assertSessionHasNoErrors();
        $this->assertSame('approved', $pendingPet->fresh()->moderation_status);
        $this->get(route('hewan.index'))->assertSee('Luna Menunggu');
        $this->get(route('hewan.show', $pendingPet))->assertOk();

        $petData['nama'] = 'Milo Ditolak';
        $this->actingAs($rescuer->fresh())
            ->post(route('rescuer.pets.store'), $petData)
            ->assertRedirect()
            ->assertSessionHasNoErrors();
        $rejectedPet = Hewan::where('nama', 'Milo Ditolak')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('admin.hewan.moderate', $rejectedPet), [
                'decision' => 'rejected',
                'moderation_reason' => 'Informasi kesehatan belum lengkap.',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('rejected', $rejectedPet->fresh()->moderation_status);
        $this->get(route('hewan.index'))->assertDontSee('Milo Ditolak');
        $this->get(route('hewan.show', $rejectedPet))->assertNotFound();
    }

    public function test_rescuer_cannot_apply_to_its_own_animal(): void
    {
        $rescuer = $this->user('adopter');
        $rescuer->assignRole('rescuer');
        RescuerApplication::create([
            'user_id' => $rescuer->id,
            'account_type' => 'rescuer',
            'ktp_photo_path' => 'private/ktp.jpg',
            'selfie_ktp_path' => 'private/selfie.jpg',
            'animal_location_address' => 'Jalan Sejahtera 1',
            'facility_media_path' => 'private/facility.mp4',
            'whatsapp' => '081234567890',
            'accepted_nonprofit_terms' => true,
            'status' => RescuerApplication::APPROVED,
        ]);
        $hewan = $this->hewan($rescuer->id);

        $this->actingAs($rescuer)
            ->get(route('adopsi.create', $hewan))
            ->assertForbidden();

        $this->actingAs($rescuer)
            ->post(route('adopsi.store', $hewan), $this->adoptionData())
            ->assertForbidden();

        $this->assertDatabaseCount('adopsis', 0);
    }

    public function test_rescuer_can_adopt_other_animals_and_send_status_notifications(): void
    {
        Notification::fake();

        $rescuer = $this->user('adopter');
        $rescuer->assignRole('rescuer');
        RescuerApplication::create([
            'user_id' => $rescuer->id,
            'account_type' => 'rescuer',
            'ktp_photo_path' => 'private/ktp.jpg',
            'selfie_ktp_path' => 'private/selfie.jpg',
            'animal_location_address' => 'Jalan Sejahtera 1',
            'facility_media_path' => 'private/facility.mp4',
            'whatsapp' => '081234567890',
            'accepted_nonprofit_terms' => true,
            'status' => RescuerApplication::APPROVED,
        ]);
        $otherRescuer = $this->user('adopter');
        $otherRescuer->assignRole('rescuer');
        RescuerApplication::create([
            'user_id' => $otherRescuer->id,
            'account_type' => 'rescuer',
            'ktp_photo_path' => 'private/other-ktp.jpg',
            'selfie_ktp_path' => 'private/other-selfie.jpg',
            'animal_location_address' => 'Jalan Sejahtera 2',
            'facility_media_path' => 'private/other-facility.mp4',
            'whatsapp' => '081234567891',
            'accepted_nonprofit_terms' => true,
            'status' => RescuerApplication::APPROVED,
        ]);
        $hewanDisetujui = $this->hewan($otherRescuer->id);
        $hewanDitolak = $this->hewan($otherRescuer->id);
        $adopterDisetujui = $this->user('adopter');
        $adopterDitolak = $this->user('adopter');

        $this->actingAs($rescuer)
            ->get(route('adopsi.create', $hewanDisetujui))
            ->assertOk();
        $this->actingAs($rescuer)
            ->post(route('adopsi.store', $hewanDisetujui), $this->adoptionData())
            ->assertRedirect(route('adopsi.index'));
        $this->actingAs($adopterDitolak)
            ->post(route('adopsi.store', $hewanDitolak), $this->adoptionData())
            ->assertRedirect(route('adopsi.index'));

        Notification::assertSentTo($otherRescuer, PengajuanBaruNotification::class);

        $adopsiDisetujui = Adopsi::where('user_id', $rescuer->id)->firstOrFail();
        $adopsiDitolak = Adopsi::where('user_id', $adopterDitolak->id)->firstOrFail();

        $this->actingAs($rescuer)
            ->get(route('rescuer.pets.edit', $hewanDisetujui))
            ->assertNotFound();
        $this->actingAs($rescuer)
            ->post(route('rescuer.adoptions.approve', $adopsiDisetujui), ['catatan' => 'Tidak berwenang.'])
            ->assertForbidden();

        $this->actingAs($otherRescuer)
            ->get(route('rescuer.adoptions.index'))
            ->assertOk();

        $this->actingAs($otherRescuer)
            ->post(route('rescuer.adoptions.approve', $adopsiDisetujui), ['catatan' => 'Siap melanjutkan.'])
            ->assertSessionHasNoErrors();
        $this->actingAs($otherRescuer)
            ->post(route('rescuer.adoptions.reject', $adopsiDitolak), ['catatan' => 'Belum memenuhi kriteria.'])
            ->assertSessionHasNoErrors();

        $this->assertSame(Adopsi::DISETUJUI, $adopsiDisetujui->fresh()->status);
        $this->assertSame(Adopsi::DITOLAK, $adopsiDitolak->fresh()->status);
        Notification::assertSentTo($rescuer, StatusPengajuanNotification::class);
        Notification::assertSentTo($adopterDitolak, StatusPengajuanNotification::class);
    }

    public function test_chat_endpoints_are_removed_without_deleting_historical_tables(): void
    {
        $adopter = $this->user('adopter');

        $this->actingAs($adopter)->get('/chat')->assertNotFound();
        $this->actingAs($adopter)->post('/chat/dukungan')->assertNotFound();
        $this->assertTrue(Schema::hasTable('conversations'));
        $this->assertTrue(Schema::hasTable('messages'));
    }
}
