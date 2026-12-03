<?php

namespace Tests\Feature;

use App\Models\Hewan;
use App\Models\Kategori;
use App\Models\User;
use App\Notifications\HewanDisukaiNotification;
use App\Notifications\PengajuanBaruNotification;
use App\Notifications\StatusPengajuanNotification;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class MarketplaceListingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    private function applicationData(string $nama = 'Calon Pembeli'): array
    {
        return [
            'nama_lengkap' => $nama,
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

    public function test_paid_listing_shows_price_and_requires_an_application_before_contact(): void
    {
        $owner = $this->user('penjual');
        $hewan = $this->hewan([
            'pemilik_id' => $owner->id,
            'tipe_iklan' => Hewan::BERBAYAR,
            'harga' => 1500000,
            'lokasi' => 'Bandung',
            'kontak_wa' => '081234567890',
        ]);

        $this->get(route('hewan.show', $hewan))
            ->assertOk()
            ->assertSee('Rp 1.500.000')
            ->assertSee('Bandung')
            ->assertSee('Masuk untuk mengajukan')
            ->assertSee('PetHaven tidak memproses pembayaran')
            ->assertDontSee('wa.me/6281234567890');
    }

    public function test_free_listing_shows_application_form_for_logged_in_buyer(): void
    {
        $hewan = $this->hewan(['lokasi' => 'Bandung', 'pemilik_id' => $this->user('penjual')->id]);
        $buyer = $this->user();

        $this->actingAs($buyer)->get(route('hewan.show', $hewan))
            ->assertOk()
            ->assertSee('Gratis')
            ->assertSee('Bandung')
            ->assertSee('Ajukan adopsi/beli')
            ->assertDontSee('Ajukan adopsi gratis')
            ->assertSee(route('adopsi.create', $hewan));
    }

    public function test_admin_can_submit_an_adoption_application_with_the_same_terms_form(): void
    {
        Notification::fake();
        $admin = $this->user('admin');
        $owner = $this->user('penjual');
        $hewan = $this->hewan([
            'pemilik_id' => $owner->id,
            'tipe_iklan' => Hewan::BERBAYAR,
            'harga' => 1500000,
        ]);

        $this->actingAs($admin)
            ->get(route('hewan.show', $hewan))
            ->assertOk()
            ->assertSee('Ajukan adopsi/beli');

        $this->get(route('adopsi.create', $hewan))
            ->assertOk()
            ->assertSee('Syarat dan ketentuan')
            ->assertSee('Kirim Pengajuan');

        $data = $this->applicationData('Admin Pembeli');
        $this->post(route('adopsi.store', $hewan), $data)
            ->assertRedirect(route('adopsi.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('adopsis', [
            'user_id' => $admin->id,
            'hewan_id' => $hewan->id,
            'terms_accepted' => 1,
        ]);
        Notification::assertSentTo($owner, PengajuanBaruNotification::class);
        $this->get(route('adopsi.index'))->assertOk();
    }

    public function test_buyer_can_submit_paid_listing_and_owner_receives_private_application(): void
    {
        Notification::fake();
        $owner = $this->user('penjual');
        $buyer = $this->user();
        $hewan = $this->hewan([
            'pemilik_id' => $owner->id,
            'tipe_iklan' => Hewan::BERBAYAR,
            'harga' => 1500000,
            'kontak_wa' => '081111111111',
        ]);
        $data = $this->applicationData();

        $this->actingAs($buyer)
            ->post(route('adopsi.store', $hewan), $data)
            ->assertRedirect(route('adopsi.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('adopsis', [
            'user_id' => $buyer->id,
            'pemilik_id' => $owner->id,
            'hewan_id' => $hewan->id,
            'nama_lengkap' => 'Adopter Pengujian',
            'no_telepon' => $data['no_telepon'],
            'alamat' => 'Jl. Mawar No. 1, Bandung',
            'jumlah_anggota_keluarga' => $data['jumlah_anggota_keluarga'],
            'persetujuan_keluarga' => 1,
            'jumlah_hewan_dipelihara' => $data['jumlah_hewan_dipelihara'],
            'kesiapan_kebutuhan' => $data['kesiapan_kebutuhan'],
            'status' => 'menunggu',
            'terms_accepted' => 1,
        ]);
        $this->assertDatabaseHas('adopsis', [
            'user_id' => $buyer->id,
            'terms_accepted' => 1,
            'terms_version' => 1,
        ]);
        Notification::assertSentTo($owner, PengajuanBaruNotification::class);
    }

    public function test_buyer_must_submit_the_household_and_care_screening(): void
    {
        $buyer = $this->user();
        $hewan = $this->hewan(['pemilik_id' => $this->user()->id]);
        $data = $this->applicationData();
        unset($data['jumlah_anggota_keluarga'], $data['persetujuan_keluarga'], $data['jumlah_hewan_dipelihara'], $data['kesiapan_kebutuhan']);

        $this->actingAs($buyer)
            ->post(route('adopsi.store', $hewan), $data)
            ->assertSessionHasErrors([
                'jumlah_anggota_keluarga',
                'persetujuan_keluarga',
                'jumlah_hewan_dipelihara',
                'kesiapan_kebutuhan',
            ]);

        $this->assertDatabaseCount('adopsis', 0);
    }

    public function test_owner_history_is_private_and_staff_cannot_process_owner_applications(): void
    {
        $owner = $this->user('penjual');
        $otherOwner = $this->user('penjual');
        $buyer = $this->user();
        $otherBuyer = $this->user();
        $hewan = $this->hewan(['pemilik_id' => $owner->id]);
        $hewanLain = $this->hewan(['nama' => 'Bello', 'pemilik_id' => $otherOwner->id]);
        $adopsi = $hewan->adopsis()->create($this->applicationData() + [
            'user_id' => $buyer->id,
            'pemilik_id' => $owner->id,
            'status' => 'menunggu',
        ]);
        $hewanLain->adopsis()->create($this->applicationData('Pembeli Lain') + [
            'user_id' => $otherBuyer->id,
            'pemilik_id' => $otherOwner->id,
            'status' => 'menunggu',
        ]);

        $this->actingAs($owner)
            ->get(route('pemilik.pengajuan.index'))
            ->assertOk()
            ->assertSee('Calon Pembeli')
            ->assertDontSee('Pembeli Lain');

        $this->actingAs($this->user('admin'))
            ->get(route('admin.adopsi.index'))
            ->assertOk()
            ->assertDontSee('Calon Pembeli')
            ->assertDontSee('Pembeli Lain');

        $this->post(route('admin.adopsi.setujui', $adopsi))
            ->assertNotFound();

        $this->assertDatabaseHas('adopsis', ['id' => $adopsi->id, 'status' => 'menunggu']);
    }

    public function test_only_listing_owner_can_accept_once_and_then_contact_buyer_via_whatsapp(): void
    {
        Notification::fake();
        $owner = $this->user('penjual');
        $otherOwner = $this->user('penjual');
        $buyer = $this->user();
        $otherBuyer = $this->user();
        $hewan = $this->hewan(['pemilik_id' => $owner->id]);
        $adopsi = $hewan->adopsis()->create($this->applicationData() + [
            'user_id' => $buyer->id,
            'pemilik_id' => $owner->id,
            'status' => 'menunggu',
        ]);
        $pengajuanLain = $hewan->adopsis()->create($this->applicationData('Pembeli Cadangan') + [
            'user_id' => $otherBuyer->id,
            'pemilik_id' => $owner->id,
            'status' => 'menunggu',
        ]);

        $this->actingAs($otherOwner)
            ->get(route('pemilik.pengajuan.show', $adopsi))
            ->assertNotFound();
        $this->post(route('pemilik.pengajuan.setujui', $adopsi))
            ->assertNotFound();

        $this->actingAs($owner)
            ->get(route('pemilik.pengajuan.show', $adopsi))
            ->assertOk()
            ->assertSee('Calon Pembeli')
            ->assertSee('081234567890')
            ->assertSee('Jl. Mawar No. 10, Bandung')
            ->assertSee('Terima Pengajuan');

        $hewan->update(['status' => Hewan::DALAM_PROSES_SELEKSI]);

        $this->from(route('pemilik.pengajuan.show', $adopsi))
            ->post(route('pemilik.pengajuan.setujui', $adopsi))
            ->assertRedirect(route('pemilik.pengajuan.show', $adopsi));

        $this->assertDatabaseHas('adopsis', ['id' => $adopsi->id, 'status' => 'disetujui', 'diproses_oleh' => $owner->id]);
        $this->assertDatabaseHas('adopsis', ['id' => $pengajuanLain->id, 'status' => 'ditolak']);
        $this->assertDatabaseHas('hewans', ['id' => $hewan->id, 'status' => Hewan::TERADOPSI]);
        Notification::assertSentTo($buyer, StatusPengajuanNotification::class);
        Notification::assertSentTo($otherBuyer, StatusPengajuanNotification::class);

        $this->get(route('pemilik.pengajuan.show', $adopsi))
            ->assertOk()
            ->assertSee('Hubungi calon adopter via WhatsApp')
            ->assertSee('wa.me/6281234567890');

        $this->post(route('pemilik.pengajuan.setujui', $adopsi))
            ->assertSessionHas('error');
    }

    public function test_rejected_application_has_no_whatsapp_contact_action(): void
    {
        $owner = $this->user('penjual');
        $buyer = $this->user();
        $hewan = $this->hewan(['pemilik_id' => $owner->id]);
        $adopsi = $hewan->adopsis()->create($this->applicationData() + [
            'user_id' => $buyer->id,
            'pemilik_id' => $owner->id,
            'status' => 'menunggu',
        ]);

        $this->actingAs($owner)
            ->from(route('pemilik.pengajuan.show', $adopsi))
            ->post(route('pemilik.pengajuan.tolak', $adopsi), ['catatan' => 'Belum sesuai kebutuhan hewan.'])
            ->assertRedirect(route('pemilik.pengajuan.show', $adopsi));

        $this->assertDatabaseHas('adopsis', ['id' => $adopsi->id, 'status' => 'ditolak']);

        $this->get(route('pemilik.pengajuan.show', $adopsi))
            ->assertOk()
            ->assertSee('Ditolak')
            ->assertDontSee('Hubungi calon adopter via WhatsApp');
    }

    public function test_adopter_can_like_a_listing_and_notify_its_owner(): void
    {
        Notification::fake();
        $owner = $this->user();
        $adopter = $this->user();
        $hewan = $this->hewan(['pemilik_id' => $owner->id]);

        $response = $this->actingAs($adopter)->post(route('hewan.suka.store', $hewan));

        $response->assertRedirect();
        $this->assertDatabaseHas('hewan_likes', ['hewan_id' => $hewan->id, 'user_id' => $adopter->id]);
        Notification::assertSentTo($owner, HewanDisukaiNotification::class);
    }

    public function test_guest_must_sign_in_to_like_a_listing(): void
    {
        $hewan = $this->hewan();

        $this->post(route('hewan.suka.store', $hewan))->assertRedirect(route('login'));

        $this->assertDatabaseCount('hewan_likes', 0);
    }

    public function test_owner_cannot_like_their_own_listing(): void
    {
        $owner = $this->user();
        $hewan = $this->hewan(['pemilik_id' => $owner->id]);

        $this->actingAs($owner)
            ->post(route('hewan.suka.store', $hewan))
            ->assertForbidden();

        $this->assertDatabaseCount('hewan_likes', 0);
    }

    public function test_unavailable_listing_does_not_offer_a_like_action(): void
    {
        $hewan = $this->hewan(['status' => Hewan::TERADOPSI]);

        $this->get(route('hewan.show', $hewan))
            ->assertOk()
            ->assertDontSee(route('hewan.suka.store', $hewan), false);
    }

    public function test_admin_must_set_a_price_for_a_paid_listing(): void
    {
        $admin = $this->user('admin');
        $kategori = Kategori::firstOrCreate(['slug' => 'anjing'], ['nama' => 'Anjing']);
        $data = [
            'kategori_id' => $kategori->id,
            'nama' => 'Poodle',
            'jenis_kelamin' => 'betina',
            'umur_bulan' => 5,
            'deskripsi' => 'Poodle sehat dan aktif mencari rumah baru.',
            'tipe_iklan' => Hewan::BERBAYAR,
            'lokasi' => 'Bandung',
        ];

        $this->actingAs($admin)
            ->post(route('admin.hewan.store'), $data)
            ->assertSessionHasErrors('harga');

        $this->assertDatabaseMissing('hewans', ['nama' => 'Poodle']);

        $this->post(route('admin.hewan.store'), $data + [
            'harga' => 1500000,
            'kontak_wa' => '081234567890',
        ])->assertRedirect(route('admin.hewan.index'));

        $this->assertDatabaseHas('hewans', [
            'nama' => 'Poodle',
            'tipe_iklan' => Hewan::BERBAYAR,
            'harga' => 1500000,
            'lokasi' => 'Bandung',
            'kontak_wa' => '081234567890',
        ]);
    }

    public function test_footer_provides_the_admin_whatsapp_contact(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Hubungi admin via WhatsApp: 085704774782')
            ->assertSee('wa.me/6285704774782');
    }
}
