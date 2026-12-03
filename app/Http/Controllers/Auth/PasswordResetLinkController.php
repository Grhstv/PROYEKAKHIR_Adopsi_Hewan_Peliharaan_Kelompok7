<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PasswordResetLinkController extends Controller
{
    private const SESSION_EMAIL = 'password_reset.email';

    private const SESSION_VERIFIED_UNTIL = 'password_reset.verified_until';

    public function __construct(private OtpService $otp) {}

    /**
     * Display the password reset link request view.
     */
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Handle an incoming password reset link request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $request->session()->forget([self::SESSION_EMAIL, self::SESSION_VERIFIED_UNTIL]);
        $user = User::where('email', $data['email'])->first();

        if ($user?->hasRole('admin')) {
            return $this->sendLegacyResetLink($request);
        }

        $rateLimitKey = 'password-reset-otp:'.$request->ip();
        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Terlalu banyak permintaan. Coba lagi dalam satu menit.']);
        }
        RateLimiter::hit($rateLimitKey, 60);

        $request->session()->put(self::SESSION_EMAIL, $data['email']);

        if (! $user) {
            return redirect()->route('password.otp.verify')
                ->with('status', 'Jika akun pengguna terdaftar, kode OTP akan dikirim ke email tersebut.');
        }

        $purpose = OtpService::PURPOSE_PASSWORD_RESET;
        if ($this->otp->cooldownRemaining($user, $purpose) > 0 || $this->otp->sendLimitReached($user, $purpose)) {
            return redirect()->route('password.otp.verify')
                ->with('status', 'Jika akun pengguna terdaftar, kode OTP telah dikirim atau dapat diminta kembali setelah jeda.');
        }

        try {
            $this->otp->issue($user, $request->ip(), $purpose);
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Kode OTP gagal dikirim. Coba lagi beberapa saat lagi.']);
        }

        return redirect()->route('password.otp.verify')
            ->with('status', 'Kode OTP pemulihan telah dikirim ke email terdaftar.');
    }

    public function verifyOtpForm(Request $request): View|RedirectResponse
    {
        $email = $request->session()->get(self::SESSION_EMAIL);
        if (! is_string($email) || $email === '') {
            return redirect()->route('password.request');
        }

        $user = User::where('email', $email)->first();

        return view('auth.verify-password-otp', [
            'email' => $this->maskEmail($email),
            'ttl' => config('otp.ttl_minutes'),
            'cooldown' => $user && ! $user->hasRole('admin')
                ? $this->otp->cooldownRemaining($user, OtpService::PURPOSE_PASSWORD_RESET)
                : 0,
        ]);
    }

    public function verifyOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'digits:'.config('otp.length')],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits' => 'Kode OTP harus berupa :digits digit angka.',
        ]);

        $user = $this->pendingUser($request);
        if (! $user || $user->hasRole('admin')) {
            return back()->withErrors(['otp' => 'Kode OTP salah atau tidak berlaku.']);
        }

        $result = $this->otp->verify(
            $user,
            (string) $request->input('otp'),
            OtpService::PURPOSE_PASSWORD_RESET,
        );

        if ($result !== OtpService::OK) {
            $message = match ($result) {
                OtpService::EXPIRED => 'Kode OTP sudah kedaluwarsa. Minta kode baru.',
                OtpService::LOCKED => 'Terlalu banyak percobaan salah. Minta kode baru.',
                OtpService::NOT_FOUND => 'Kode OTP salah atau tidak berlaku.',
                default => 'Kode OTP salah. Sisa percobaan: '.$this->otp->sisaPercobaan($user, OtpService::PURPOSE_PASSWORD_RESET).'.',
            };

            return back()->withErrors(['otp' => $message]);
        }

        $request->session()->regenerate();
        $request->session()->put(
            self::SESSION_VERIFIED_UNTIL,
            now()->addMinutes(config('otp.ttl_minutes'))->timestamp,
        );

        return redirect()->route('password.otp.reset.form');
    }

    public function resendOtp(Request $request): RedirectResponse
    {
        $user = $this->pendingUser($request);
        if (! $user || $user->hasRole('admin')) {
            return back()->with('status', 'Jika akun pengguna terdaftar, kode OTP akan dikirim ke email tersebut.');
        }

        $purpose = OtpService::PURPOSE_PASSWORD_RESET;
        if (($seconds = $this->otp->cooldownRemaining($user, $purpose)) > 0) {
            return back()->withErrors(['otp' => "Tunggu {$seconds} detik sebelum meminta kode baru."]);
        }
        if ($this->otp->sendLimitReached($user, $purpose)) {
            return back()->withErrors(['otp' => 'Batas pengiriman kode per jam tercapai. Coba lagi nanti.']);
        }

        try {
            $this->otp->issue($user, $request->ip(), $purpose);
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['otp' => 'Email OTP gagal dikirim. Coba lagi beberapa saat lagi.']);
        }

        return back()->with('status', 'Kode OTP baru telah dikirim ke email Anda.');
    }

    public function resetOtpForm(Request $request): View|RedirectResponse
    {
        if (! $this->verifiedUser($request)) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Sesi pemulihan berakhir. Minta kode OTP baru.']);
        }

        return view('auth.reset-password-otp');
    }

    public function resetOtp(Request $request): RedirectResponse
    {
        $user = $this->verifiedUser($request);
        if (! $user) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Sesi pemulihan berakhir. Minta kode OTP baru.']);
        }

        $data = $request->validate([
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        DB::transaction(function () use ($data, $user): void {
            $user->forceFill([
                'password' => Hash::make($data['password']),
                'remember_token' => Str::random(60),
            ])->save();

            $user->otpVerifications()
                ->where('purpose', OtpService::PURPOSE_PASSWORD_RESET)
                ->whereNull('used_at')
                ->update(['used_at' => now()]);

            DB::table('password_reset_tokens')->where('email', $user->email)->delete();
        });

        event(new PasswordReset($user));
        $request->session()->forget([self::SESSION_EMAIL, self::SESSION_VERIFIED_UNTIL]);

        return redirect()->route('login')->with('status', 'Kata sandi berhasil diubah. Silakan masuk kembali.');
    }

    private function sendLegacyResetLink(Request $request): RedirectResponse
    {
        // We will send the password reset link to this user. Once we have attempted
        // to send the link, we will examine the response then see the message we
        // need to show to the user. Finally, we'll send out a proper response.
        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status == Password::RESET_LINK_SENT
                    ? back()->with('status', __($status))
                    : back()->withInput($request->only('email'))
                        ->withErrors(['email' => __($status)]);
    }

    private function pendingUser(Request $request): ?User
    {
        $email = $request->session()->get(self::SESSION_EMAIL);
        if (! is_string($email) || $email === '') {
            return null;
        }

        return User::where('email', $email)->first();
    }

    private function verifiedUser(Request $request): ?User
    {
        $verifiedUntil = $request->session()->get(self::SESSION_VERIFIED_UNTIL);
        if (! is_numeric($verifiedUntil) || (int) $verifiedUntil <= now()->timestamp) {
            $request->session()->forget([self::SESSION_EMAIL, self::SESSION_VERIFIED_UNTIL]);

            return null;
        }

        $user = $this->pendingUser($request);
        if (! $user || $user->hasRole('admin')) {
            $request->session()->forget([self::SESSION_EMAIL, self::SESSION_VERIFIED_UNTIL]);

            return null;
        }

        return $user;
    }

    private function maskEmail(string $email): string
    {
        [$name, $domain] = explode('@', $email, 2) + [1 => ''];

        return mb_substr($name, 0, 2).str_repeat('*', max(1, mb_strlen($name) - 2)).'@'.$domain;
    }
}
