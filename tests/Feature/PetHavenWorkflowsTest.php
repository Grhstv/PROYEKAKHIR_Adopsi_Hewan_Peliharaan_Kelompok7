<?php

namespace Tests\Feature;

use App\Models\Adopsi;
use App\Models\AdoptionFeeDispute;
use App\Models\Conversation;
use App\Models\Hewan;
use App\Models\Kategori;
use App\Models\Message;
use App\Models\RescuerApplication;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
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
        $rescuer->refresh();
        $this->actingAs($rescuer)->get(route('rescuer.pets.index'))->assertOk();
    }

    public function test_chat_is_private_and_warns_about_off_platform_transfers(): void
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
        $adopter = $this->user('adopter');

        $this->actingAs($adopter)->post(route('chat.start', $hewan))->assertRedirect();
        $conversation = Conversation::firstOrFail();
        $this->assertDatabaseHas('messages', ['conversation_id' => $conversation->id, 'type' => Message::PET_CARD]);
        $this->get(route('chat.show', $conversation))->assertOk()->assertSee('Aman di PetHaven');

        $this->post(route('chat.store', $conversation), ['body' => 'Silakan transfer ke rekening 123456789012'])
            ->assertRedirect();
        $this->assertDatabaseHas('messages', ['conversation_id' => $conversation->id, 'type' => Message::SECURITY]);

        $otherUser = $this->user('adopter');
        $this->actingAs($otherUser)->get(route('chat.show', $conversation))->assertForbidden();
    }
}
