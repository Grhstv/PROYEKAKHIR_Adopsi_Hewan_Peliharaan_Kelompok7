<?php

namespace Tests\Feature;

use App\Mail\SendOtpMail;
use App\Models\OtpVerification;
use App\Models\RescuerApplication;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OtpLoginTest extends TestCase
{
    use RefreshDatabase;

    private string $kode = '';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        Mail::fake();
    }

    private function loginLangkahSatu(string $role = 'adopter'): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect(route('otp.verify'));

        Mail::assertSent(SendOtpMail::class, function (SendOtpMail $m) use ($user) {
            $this->kode = $m->kode;

            return $m->hasTo($user->email);
        });

        return $user;
    }

    public function test_kode_6_digit_dikirim_dan_disimpan_sebagai_hash(): void
    {
        $user = $this->loginLangkahSatu();

        $this->assertMatchesRegularExpression('/^\d{6}$/', $this->kode);
        $otp = OtpVerification::where('user_id', $user->id)->firstOrFail();
        $this->assertNotSame($this->kode, $otp->code_hash);
        $this->assertTrue($otp->expires_at->between(now()->addMinutes(4), now()->addMinutes(5)->addSecond()));
        $this->assertGuest();
    }

    public function test_otp_benar_masuk_ke_dashboard_sesuai_role(): void
    {
        foreach ([
            'admin' => 'admin.dashboard',
            'petugas' => 'petugas.dashboard',
            'adopter' => 'dashboard',
        ] as $role => $tujuan) {
            $user = $this->loginLangkahSatu($role);

            $this->post('/verify-otp', ['otp' => $this->kode])
                ->assertRedirect(route($tujuan, absolute: false));
            $this->assertAuthenticatedAs($user);

            if ($role === 'adopter') {
                $this->get(route('dashboard'))
                    ->assertOk()
                    ->assertViewIs('dashboard')
                    ->assertSee('Dashboard');
            } else {
                $this->get('/dashboard')->assertRedirect(route($tujuan));
            }

            auth()->logout();
            $this->flushSession();
        }

        $rescuer = $this->loginLangkahSatu('rescuer');
        RescuerApplication::create([
            'user_id' => $rescuer->id,
            'account_type' => 'rescuer',
            'ktp_photo_path' => 'private/ktp.jpg',
            'selfie_ktp_path' => 'private/selfie.jpg',
            'animal_location_address' => 'Jalan Sejahtera 1',
            'application_reason' => 'Saya ingin membantu hewan terlantar.',
            'facility_media_path' => 'private/facility.mp4',
            'whatsapp' => '081234567890',
            'accepted_nonprofit_terms' => true,
            'status' => RescuerApplication::APPROVED,
        ]);

        $this->post('/verify-otp', ['otp' => $this->kode])
            ->assertRedirect(route('rescuer.pets.index', absolute: false));
        $this->assertAuthenticatedAs($rescuer);
        $this->get(route('rescuer.pets.index'))->assertOk();
    }

    public function test_pending_and_rejected_rescuer_applicants_keep_the_adopter_dashboard(): void
    {
        foreach ([RescuerApplication::PENDING, RescuerApplication::REJECTED] as $status) {
            $user = $this->loginLangkahSatu('adopter');
            RescuerApplication::create([
                'user_id' => $user->id,
                'account_type' => 'rescuer',
                'ktp_photo_path' => 'private/ktp.jpg',
                'selfie_ktp_path' => 'private/selfie.jpg',
                'animal_location_address' => 'Jalan Sejahtera 1',
                'application_reason' => 'Saya ingin membantu hewan terlantar.',
                'facility_media_path' => 'private/facility.mp4',
                'whatsapp' => '081234567890',
                'accepted_nonprofit_terms' => true,
                'status' => $status,
            ]);

            $this->post('/verify-otp', ['otp' => $this->kode])
                ->assertRedirect(route('dashboard', absolute: false));
            $this->assertFalse($user->fresh()->hasRole('rescuer'));
            $this->get(route('dashboard'))->assertOk()->assertViewIs('dashboard');

            auth()->logout();
            $this->flushSession();
        }
    }

    public function test_otp_hanya_bisa_dipakai_sekali(): void
    {
        $user = $this->loginLangkahSatu();
        $kode = $this->kode;
        $this->post('/verify-otp', ['otp' => $kode])->assertRedirect();
        $this->assertAuthenticated();

        auth()->logout();
        $this->flushSession();
        $this->session(['otp.user_id' => $user->id]);
        $this->post('/verify-otp', ['otp' => $kode])->assertSessionHasErrors('otp');
        $this->assertGuest();
    }

    public function test_otp_kedaluwarsa_ditolak(): void
    {
        $this->loginLangkahSatu();
        $this->travel(6)->minutes();

        $this->post('/verify-otp', ['otp' => $this->kode])->assertSessionHasErrors('otp');
        $this->assertGuest();
    }

    public function test_percobaan_salah_dibatasi(): void
    {
        $user = $this->loginLangkahSatu();
        $salah = $this->kode === '000000' ? '111111' : '000000';

        for ($i = 0; $i < 5; $i++) {
            $this->post('/verify-otp', ['otp' => $salah])->assertSessionHasErrors('otp');
        }
        // Setelah batas tercapai, kode yang benar pun ditolak
        $this->post('/verify-otp', ['otp' => $this->kode])->assertSessionHasErrors('otp');
        $this->assertGuest();
        $this->assertSame(5, OtpVerification::where('user_id', $user->id)->first()->attempts);
    }

    public function test_kirim_ulang_memiliki_jeda_lalu_membuat_kode_baru(): void
    {
        $this->loginLangkahSatu();
        $lama = $this->kode;

        $this->post('/verify-otp/resend')->assertSessionHasErrors('otp');
        Mail::assertSent(SendOtpMail::class, 1);

        $this->travel(61)->seconds();
        $this->post('/verify-otp/resend')->assertSessionHas('success');
        Mail::assertSent(SendOtpMail::class, 2);

        // Kode lama tidak berlaku lagi
        $baru = null;
        Mail::assertSent(SendOtpMail::class, function ($m) use (&$baru) {
            $baru = $m->kode;

            return true;
        });
        if ($lama !== $baru) {
            $this->post('/verify-otp', ['otp' => $lama])->assertSessionHasErrors('otp');
        }
        $this->assertGuest();
    }

    public function test_password_salah_tidak_mengirim_otp(): void
    {
        $user = User::factory()->create();
        $this->post('/login', ['email' => $user->email, 'password' => 'salah'])->assertSessionHasErrors('email');
        Mail::assertNothingSent();
    }

    public function test_halaman_otp_tanpa_sesi_diarahkan_ke_login(): void
    {
        $this->get('/verify-otp')->assertRedirect(route('login'));
    }
}
