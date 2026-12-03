<?php

namespace Tests\Feature\Auth;

use App\Mail\SendPasswordResetOtpMail;
use App\Models\OtpVerification;
use App\Models\User;
use App\Services\OtpService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    private function admin(): User
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        return $admin;
    }

    public function test_reset_password_link_screen_can_be_rendered(): void
    {
        $response = $this->get('/forgot-password');

        $response->assertStatus(200);
    }

    public function test_reset_password_link_can_be_requested(): void
    {
        Notification::fake();
        Mail::fake();

        $user = $this->admin();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class);
        Mail::assertNotSent(SendPasswordResetOtpMail::class);
        $this->assertDatabaseMissing('otp_verifications', [
            'user_id' => $user->id,
            'purpose' => OtpService::PURPOSE_PASSWORD_RESET,
        ]);
    }

    public function test_admin_cannot_use_the_customer_otp_password_reset_flow(): void
    {
        $admin = $this->admin();
        OtpVerification::create([
            'user_id' => $admin->id,
            'purpose' => OtpService::PURPOSE_PASSWORD_RESET,
            'code_hash' => Hash::make('123456'),
            'expires_at' => now()->addMinutes(5),
        ]);

        $this->withSession(['password_reset.email' => $admin->email])
            ->post(route('password.otp.check'), ['otp' => '123456'])
            ->assertSessionHasErrors('otp');

        $this->assertTrue(Hash::check('password', $admin->fresh()->password));
    }

    public function test_reset_password_screen_can_be_rendered(): void
    {
        Notification::fake();

        $user = $this->admin();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) {
            $response = $this->get('/reset-password/'.$notification->token);

            $response->assertStatus(200);

            return true;
        });
    }

    public function test_password_can_be_reset_with_valid_token(): void
    {
        Notification::fake();

        $user = $this->admin();

        $this->post('/forgot-password', ['email' => $user->email]);

        Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
            $response = $this->post('/reset-password', [
                'token' => $notification->token,
                'email' => $user->email,
                'password' => 'password',
                'password_confirmation' => 'password',
            ]);

            $response
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('login'));

            return true;
        });
    }

    public function test_non_admin_can_reset_password_with_one_time_email_otp(): void
    {
        Mail::fake();
        Notification::fake();

        $user = User::factory()->create();
        $user->assignRole('adopter');
        $oldRememberToken = $user->getRememberToken();

        $this->post('/forgot-password', ['email' => $user->email])
            ->assertRedirect(route('password.otp.verify'))
            ->assertSessionHas('status');

        $code = '';
        Mail::assertSent(SendPasswordResetOtpMail::class, function (SendPasswordResetOtpMail $mail) use ($user, &$code) {
            $code = $mail->kode;

            return $mail->hasTo($user->email);
        });
        Notification::assertNothingSent();

        $otp = OtpVerification::where('user_id', $user->id)
            ->where('purpose', OtpService::PURPOSE_PASSWORD_RESET)
            ->firstOrFail();
        $this->assertTrue(Hash::check($code, $otp->code_hash));
        $this->assertSame(OtpService::NOT_FOUND, app(OtpService::class)->verify($user, $code));

        $wrongCode = $code === '000000' ? '000001' : '000000';
        $this->post(route('password.otp.check'), ['otp' => $wrongCode])
            ->assertSessionHasErrors('otp');
        $this->assertTrue(Hash::check('password', $user->fresh()->password));

        $this->post(route('password.otp.check'), ['otp' => $code])
            ->assertRedirect(route('password.otp.reset.form'));
        $this->get(route('password.otp.reset.form'))->assertOk()->assertSee('Buat kata sandi baru');

        $newPassword = 'new-password-123';
        $this->post(route('password.otp.reset'), [
            'password' => $newPassword,
            'password_confirmation' => $newPassword,
        ])->assertRedirect(route('login'))->assertSessionHas('status');

        $this->assertTrue(Hash::check($newPassword, $user->fresh()->password));
        $this->assertNotSame($oldRememberToken, $user->fresh()->getRememberToken());
        $this->assertNotNull($otp->fresh()->used_at);
        $this->assertGuest();
    }
}
