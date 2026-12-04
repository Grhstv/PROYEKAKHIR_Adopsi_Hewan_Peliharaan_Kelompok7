<?php

namespace Tests\Feature;

use App\Models\Hewan;
use App\Models\Kategori;
use App\Models\User;
use App\Notifications\HewanDisukaiNotification;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdoptionCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    private function applicationData(): array
    {
        return [
            'nama_lengkap' => 'Calon Adopter',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Mawar No. 10, Bandung',
            'tempat_tinggal' => 'rumah_sendiri',
            'pengalaman' => 'pernah',
            'jumlah_anggota_keluarga' => 3,
            'persetujuan_keluarga' => '1',
            'jumlah_hewan_dipelihara' => 1,
            'kesiapan_kebutuhan' => 'Saya menyiapkan tempat aman, biaya rutin, waktu perawatan, dan pemeriksaan kesehatan.',
            'alasan' => 'Saya ingin merawat hewan ini dengan penuh tanggung jawab.',
            'setuju' => '1',
            'setuju_syarat' => '1',
        ];
    }

    private function user(string $role = 'adopter'): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);
        if ($role === 'adopter') {
            $user->adopterProfile()->create(AdopsiTest::profilLengkap());
        }

        return $user;
    }

    private function hewan(array $attributes = []): Hewan
    {
        $kategori = Kategori::firstOrCreate(['slug' => 'anjing'], ['nama' => 'Anjing']);

        return Hewan::create($attributes + [
            'kategori_id' => $kategori->id,
            'nama' => 'Mochi',
            'jenis_kelamin' => 'betina',
            'umur_bulan' => 8,
            'deskripsi' => 'Anjing ramah yang sedang mencari rumah baru.',
        ]);
    }

    public function test_legacy_seller_listings_are_hidden_without_deleting_their_data(): void
    {
        $owner = $this->user();
        $hewan = $this->hewan(['pemilik_id' => $owner->id]);
        DB::table('hewans')->where('id', $hewan->id)->update([
            'lokasi' => 'Bandung',
            'tipe_iklan' => 'berbayar',
            'harga' => 1500000,
            'kontak_wa' => '081234567890',
        ]);

        $this->assertDatabaseHas('hewans', [
            'id' => $hewan->id,
            'lokasi' => 'Bandung',
            'tipe_iklan' => 'berbayar',
            'harga' => 1500000,
        ]);

        $this->get(route('home'))->assertOk()->assertDontSee('Mochi');
        $this->get(route('hewan.index'))->assertOk()->assertDontSee('Mochi');
        $this->get(route('hewan.show', $hewan))->assertNotFound();
        $this->getJson(route('v1.hewan.index'))->assertJsonMissing(['nama' => 'Mochi']);
        $this->getJson(route('v1.hewan.show', $hewan))->assertNotFound();

        $adopter = $this->user();
        $this->actingAs($adopter)
            ->get(route('adopsi.create', $hewan))
            ->assertNotFound();
        $this->post(route('adopsi.store', $hewan), $this->applicationData())
            ->assertNotFound();
        $this->post(route('favorites.toggle', $hewan))->assertNotFound();
        $this->post(route('hewan.suka.store', $hewan))->assertNotFound();

        $this->assertDatabaseCount('favorites', 0);
        $this->assertDatabaseCount('hewan_likes', 0);
    }

    public function test_adopter_must_submit_household_and_care_screening(): void
    {
        $adopter = $this->user();
        $hewan = $this->hewan();
        $data = $this->applicationData();
        unset($data['jumlah_anggota_keluarga'], $data['persetujuan_keluarga'], $data['jumlah_hewan_dipelihara'], $data['kesiapan_kebutuhan']);

        $this->actingAs($adopter)
            ->post(route('adopsi.store', $hewan), $data)
            ->assertSessionHasErrors([
                'jumlah_anggota_keluarga',
                'persetujuan_keluarga',
                'jumlah_hewan_dipelihara',
                'kesiapan_kebutuhan',
            ]);

        $this->assertDatabaseCount('adopsis', 0);
    }

    public function test_adopter_can_like_an_owner_submitted_animal_and_notify_its_owner(): void
    {
        Notification::fake();
        $owner = $this->user();
        $adopter = $this->user();
        $hewan = $this->hewan(['pemilik_id' => $owner->id]);

        $this->actingAs($adopter)
            ->post(route('hewan.suka.store', $hewan))
            ->assertRedirect();

        $this->assertDatabaseHas('hewan_likes', ['hewan_id' => $hewan->id, 'user_id' => $adopter->id]);
        Notification::assertSentTo($owner, HewanDisukaiNotification::class);
    }

    public function test_guest_must_sign_in_to_like_an_animal(): void
    {
        $hewan = $this->hewan();

        $this->post(route('hewan.suka.store', $hewan))->assertRedirect(route('login'));

        $this->assertDatabaseCount('hewan_likes', 0);
    }

    public function test_owner_cannot_like_their_own_animal(): void
    {
        $owner = $this->user();
        $hewan = $this->hewan(['pemilik_id' => $owner->id]);

        $this->actingAs($owner)
            ->post(route('hewan.suka.store', $hewan))
            ->assertForbidden();

        $this->assertDatabaseCount('hewan_likes', 0);
    }

    public function test_unavailable_animal_does_not_offer_a_like_action(): void
    {
        $hewan = $this->hewan(['status' => Hewan::TERADOPSI]);

        $this->get(route('hewan.show', $hewan))
            ->assertOk()
            ->assertDontSee(route('hewan.suka.store', $hewan), false);
    }

    public function test_footer_provides_the_admin_whatsapp_contact(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Hubungi admin via WhatsApp: 085704774782')
            ->assertSee('wa.me/6285704774782');
    }
}
