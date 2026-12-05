<?php

namespace Tests\Feature;

use App\Models\Adopsi;
use App\Models\Hewan;
use App\Models\Kategori;
use App\Models\RescuerApplication;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class DashboardLayoutTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_adopter_dashboard_entry_renders_the_adopter_dashboard(): void
    {
        $adopter = User::factory()->create();
        $adopter->assignRole('adopter');

        $this->actingAs($adopter)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard')
            ->assertSee('Selamat datang kembali')
            ->assertSee('Ringkasan pengajuan');
    }

    public function test_petugas_sidebar_shows_their_last_navigation_link(): void
    {
        $petugas = User::factory()->create();
        $petugas->assignRole('petugas');

        $this->actingAs($petugas)
            ->get(route('petugas.dashboard'))
            ->assertOk()
            ->assertSee('Menu Petugas')
            ->assertSee('Riwayat')
            ->assertSee(route('petugas.riwayat.index'), false)
            ->assertSee('overflow-y-auto', false)
            ->assertSee('min-h-0', false)
            ->assertDontSee(route('notifikasi.index'), false)
            ->assertDontSee('sidebar-nav-scroll', false);
    }

    public function test_adopter_sidebar_shows_links_allowed_by_their_permissions(): void
    {
        $adopter = User::factory()->create();
        $adopter->assignRole('adopter');

        $this->actingAs($adopter)
            ->get(route('favorites.index'))
            ->assertOk()
            ->assertSee('id="dashboard-sidebar"', false)
            ->assertSee('Cari Sahabat')
            ->assertSee('Hewan Favorit')
            ->assertSee('Penitipan')
            ->assertSee('Daftar Rescuer')
            ->assertSee('Pengajuan Saya')
            ->assertSee('Laporan Adopsi')
            ->assertSee('Profil Saya')
            ->assertSee('Keluar')
            ->assertSee(route('hewan.index'), false)
            ->assertSee(route('favorites.index'), false)
            ->assertSee(route('penitipan.index'), false)
            ->assertSee(route('rescuer.apply'), false)
            ->assertSee(route('adopsi.index'), false)
            ->assertSee(route('laporan.customer'), false)
            ->assertSee(route('adopter.profile.show'), false)
            ->assertSee(route('logout'), false)
            ->assertDontSee(route('notifikasi.index'), false)
            ->assertDontSee('sidebar-nav-scroll', false)
            ->assertDontSee('Daftar Penjual')
            ->assertDontSee('Evaluasi Saya')
            ->assertDontSee('Percakapan')
            ->assertDontSee('Program Ambassador');
    }

    public function test_admin_cannot_reassign_users_to_retired_seller_role(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $adopter = User::factory()->create();
        $adopter->assignRole('adopter');
        Role::create(['name' => 'penjual', 'guard_name' => 'web']);

        $this->actingAs($admin)
            ->get(route('admin.pengguna.index'))
            ->assertOk()
            ->assertDontSee('penjual');

        $this->patch(route('admin.pengguna.role', $adopter), ['role' => 'penjual'])
            ->assertSessionHasErrors('role');

        $this->assertTrue($adopter->fresh()->hasRole('adopter'));
    }

    public function test_approved_rescuer_sidebar_links_to_rescuer_pages_and_profile(): void
    {
        $rescuer = User::factory()->create();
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

        $this->actingAs($rescuer)
            ->get(route('rescuer.pets.index'))
            ->assertOk()
            ->assertSee('id="dashboard-sidebar"', false)
            ->assertSee('Menu Adopter')
            ->assertSee('Ruang Rescuer')
            ->assertSee('Dashboard')
            ->assertSee('Cari Sahabat')
            ->assertSee('Hewan Favorit')
            ->assertSee('Pengajuan Saya')
            ->assertSee('Hewan Saya')
            ->assertSee('Pengajuan terhadap Hewan Saya')
            ->assertSee(route('rescuer.pets.index'), false)
            ->assertSee(route('rescuer.adoptions.index'), false)
            ->assertSee(route('hewan.index'), false)
            ->assertSee(route('favorites.index'), false)
            ->assertSee(route('adopsi.index'), false)
            ->assertSee(route('adopter.profile.show'), false)
            ->assertDontSee(route('notifikasi.index'), false)
            ->assertDontSee('Percakapan')
            ->assertSee(route('profile.edit'), false);

        $this->actingAs($rescuer)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard');
    }

    public function test_admin_sidebar_shows_pending_adoptions_without_the_public_search_link(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $adopter = User::factory()->create();
        $adopter->assignRole('adopter');
        $hewan = $this->createHewan();

        Adopsi::create([
            'user_id' => $adopter->id,
            'hewan_id' => $hewan->id,
            'alasan' => 'Saya siap merawat hewan ini.',
            'tempat_tinggal' => 'rumah_sendiri',
            'pengalaman' => 'pernah',
            'no_telepon' => '081234567890',
            'status' => Adopsi::MENUNGGU,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.adopsi.index'))
            ->assertOk()
            ->assertSee('aria-label="1 pengajuan menunggu verifikasi"', false)
            ->assertSee('Menu Utama')
            ->assertSee('Manajemen Adopsi')
            ->assertSee('Manajemen Hewan')
            ->assertSee('Manajemen Pengguna')
            ->assertSee('Manajemen Sistem')
            ->assertSee('Sengketa Biaya')
            ->assertSee('Laporan Adopsi')
            ->assertSee('Kelola Hewan')
            ->assertSee('Verifikasi Hewan Rescuer')
            ->assertSee('Kategori Hewan')
            ->assertSee('Pengguna')
            ->assertSee('Petugas')
            ->assertSee('Adopter')
            ->assertSee('Manajemen Penitipan')
            ->assertSee('Evaluasi')
            ->assertSee('Pengumuman')
            ->assertSee('Laporan')
            ->assertSee('Aktivitas')
            ->assertSee('Manajemen Rescuer')
            ->assertDontSee(route('notifikasi.index'), false)
            ->assertSee('Verifikasi Pendaftaran Rescuer')
            ->assertSee('Data Rescuer')
            ->assertSee('Syarat dan Ketentuan')
            ->assertSee('Pengaturan Sistem')
            ->assertSee('viewBox="0 0 24 24"', false)
            ->assertSee('sidebar-nav-scroll', false)
            ->assertSee(route('admin.adopsi.index'), false)
            ->assertSee(route('admin.adoption-disputes.index'), false)
            ->assertSee(route('admin.laporan.index'), false)
            ->assertSee(route('admin.hewan.index'), false)
            ->assertSee(route('admin.hewan.index', ['moderasi' => 'pending_review']), false)
            ->assertSee(route('admin.kategori.index'), false)
            ->assertSee(route('admin.pengguna.index'), false)
            ->assertSee(route('admin.pengguna.index', ['role' => 'rescuer']), false)
            ->assertSee(route('admin.petugas.index'), false)
            ->assertSee(route('admin.adopter.index'), false)
            ->assertSee(route('admin.syarat-ketentuan.edit'), false)
            ->assertSee(route('admin.pengaturan.index'), false)
            ->assertSee('overflow-y-auto', false)
            ->assertSee('min-h-0', false)
            ->assertSee('Profil Saya')
            ->assertSee('Keluar')
            ->assertDontSee('Cari Sahabat');
    }

    public function test_admin_can_open_each_sidebar_destination(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $destinations = [
            'admin.dashboard',
            'admin.adopsi.index',
            'admin.adoption-disputes.index',
            'admin.laporan.index',
            'admin.hewan.index',
            'admin.kategori.index',
            'admin.pengguna.index',
            'admin.petugas.index',
            'admin.adopter.index',
            'admin.rescuers.index',
            'admin.syarat-ketentuan.edit',
            'admin.penitipan.index',
            'admin.evaluasi.index',
            'admin.announcements.index',
            'admin.aktivitas.index',
            'admin.pengaturan.index',
            'admin.pengguna.index',
            'profile.edit',
        ];

        foreach ($destinations as $destination) {
            $this->actingAs($admin)
                ->get(route($destination))
                ->assertSuccessful();
        }

        $this->actingAs($admin)
            ->get(route('admin.pengguna.index', ['role' => 'rescuer']))
            ->assertSuccessful();
    }

    public function test_rescuer_animal_verification_menu_filters_pending_profiles(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $rescuer = User::factory()->create();
        $rescuer->assignRole('rescuer');

        $pendingAnimal = $this->createHewan();
        $pendingAnimal->update([
            'nama' => 'Rescuer Menunggu',
            'rescuer_id' => $rescuer->id,
            'moderation_status' => 'pending_review',
        ]);
        $approvedAnimal = $this->createHewan();
        $approvedAnimal->update([
            'nama' => 'Rescuer Disetujui',
            'rescuer_id' => $rescuer->id,
            'moderation_status' => 'approved',
        ]);
        $nonRescuerAnimal = $this->createHewan();
        $nonRescuerAnimal->update([
            'nama' => 'Bukan Hewan Rescuer',
            'moderation_status' => 'pending_review',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.hewan.index', ['moderasi' => 'pending_review']))
            ->assertOk()
            ->assertSee('Verifikasi Hewan Rescuer')
            ->assertSee('Rescuer Menunggu')
            ->assertSee($rescuer->name)
            ->assertSee('Kondisi kesehatan')
            ->assertSee('Deskripsi')
            ->assertSee('Detail')
            ->assertDontSee('Rescuer Disetujui')
            ->assertDontSee('Bukan Hewan Rescuer')
            ->assertDontSee('+ Tambah Hewan')
            ->assertDontSee('Ubah')
            ->assertSee('Setujui')
            ->assertSee('Tolak');
    }

    public function test_admin_data_rescuer_only_lists_approved_rescuer_accounts(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $approvedRescuer = User::factory()->create(['name' => 'Rescuer Aktif']);
        $approvedRescuer->assignRole(['adopter', 'rescuer']);
        RescuerApplication::create([
            'user_id' => $approvedRescuer->id,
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

        $pendingRescuer = User::factory()->create(['name' => 'Rescuer Menunggu']);
        $pendingRescuer->assignRole('adopter');
        RescuerApplication::create([
            'user_id' => $pendingRescuer->id,
            'account_type' => 'rescuer',
            'ktp_photo_path' => 'private/pending-ktp.jpg',
            'selfie_ktp_path' => 'private/pending-selfie.jpg',
            'animal_location_address' => 'Jalan Bahagia 2',
            'application_reason' => 'Ingin menolong hewan.',
            'facility_media_path' => 'private/pending-facility.mp4',
            'whatsapp' => '081234567891',
            'accepted_nonprofit_terms' => true,
            'status' => RescuerApplication::PENDING,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.pengguna.index', ['role' => 'rescuer']))
            ->assertOk()
            ->assertSee('Data Rescuer')
            ->assertSee('Rescuer Aktif')
            ->assertSee('081234567890')
            ->assertDontSee('Rescuer Menunggu');
    }

    public function test_petugas_cannot_open_admin_system_settings(): void
    {
        $petugas = User::factory()->create();
        $petugas->assignRole('petugas');

        $this->actingAs($petugas)
            ->get(route('admin.pengaturan.index'))
            ->assertForbidden();
    }

    public function test_public_animal_catalog_keeps_the_public_navigation(): void
    {
        $this->get(route('hewan.index'))
            ->assertOk()
            ->assertSee('Cari sahabat')
            ->assertDontSee('dashboard-sidebar');
    }

    private function createHewan(): Hewan
    {
        $kategori = Kategori::firstOrCreate(['slug' => 'anjing'], ['nama' => 'Anjing']);

        return Hewan::create([
            'kategori_id' => $kategori->id,
            'nama' => 'Bumi',
            'jenis_kelamin' => 'jantan',
            'umur_bulan' => 12,
            'deskripsi' => 'Anjing ramah yang membutuhkan rumah penuh kasih.',
            'status' => Hewan::TERSEDIA,
        ]);
    }
}
