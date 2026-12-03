<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class OtpController extends Controller
{
    public const SESSION_USER = 'otp.user_id';
    public const SESSION_REMEMBER = 'otp.remember';

    public function __construct(private OtpService $otp) {}

    public function create(Request $request): View|RedirectResponse
    {
        $user = $this->pendingUser($request);
        if (! $user) {
            return redirect()->route('login')->withErrors(['email' => 'Sesi verifikasi berakhir. Silakan masuk kembali.']);
        }

        return view('auth.verify-otp', [
            'email'     => $this->maskEmail($user->email),
            'ttl'       => config('otp.ttl_minutes'),
            'cooldown'  => $this->otp->cooldownRemaining($user),
            'sisa'      => $this->otp->sisaPercobaan($user),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'otp' => ['required', 'digits:'.config('otp.length')],
        ], [
            'otp.required' => 'Kode OTP wajib diisi.',
            'otp.digits'   => 'Kode OTP harus berupa :digits digit angka.',
        ]);

        $user = $this->pendingUser($request);
        if (! $user) {
            return redirect()->route('login')->withErrors(['email' => 'Sesi verifikasi berakhir. Silakan masuk kembali.']);
        }

        $hasil = $this->otp->verify($user, (string) $request->input('otp'));

        if ($hasil !== OtpService::OK) {
            $pesan = match ($hasil) {
                OtpService::EXPIRED => 'Kode OTP sudah kedaluwarsa. Kirim ulang kode baru.',
                OtpService::LOCKED  => 'Terlalu banyak percobaan salah. Kirim ulang kode baru untuk melanjutkan.',
                OtpService::NOT_FOUND => 'Kode OTP tidak ditemukan atau sudah digunakan. Kirim ulang kode baru.',
                default => 'Kode OTP salah. Sisa percobaan: '.$this->otp->sisaPercobaan($user).'.',
            };

            return back()->withErrors(['otp' => $pesan]);
        }

        $remember = (bool) $request->session()->pull(self::SESSION_REMEMBER, false);
        $request->session()->forget(self::SESSION_USER);

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    public function resend(Request $request): RedirectResponse
    {
        $user = $this->pendingUser($request);
        if (! $user) {
            return redirect()->route('login')->withErrors(['email' => 'Sesi verifikasi berakhir. Silakan masuk kembali.']);
        }

        if (($sisa = $this->otp->cooldownRemaining($user)) > 0) {
            return back()->withErrors(['otp' => "Tunggu {$sisa} detik sebelum meminta kode baru."]);
        }
        if ($this->otp->sendLimitReached($user)) {
            return back()->withErrors(['otp' => 'Batas pengiriman kode per jam tercapai. Coba lagi nanti.']);
        }

        try {
            $this->otp->issue($user, $request->ip());
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['otp' => 'Email OTP gagal dikirim. Coba lagi beberapa saat lagi.']);
        }

        return back()->with('success', 'Kode OTP baru telah dikirim ke email Anda.');
    }

    private function pendingUser(Request $request): ?User
    {
        $id = $request->session()->get(self::SESSION_USER);

        return $id ? User::find($id) : null;
    }

    private function maskEmail(string $email): string
    {
        [$nama, $domain] = explode('@', $email, 2) + [1 => ''];

        return mb_substr($nama, 0, 2).str_repeat('*', max(1, mb_strlen($nama) - 2)).'@'.$domain;
    }
}
