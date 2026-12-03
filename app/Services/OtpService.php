<?php

namespace App\Services;

use App\Mail\SendOtpMail;
use App\Mail\SendPasswordResetOtpMail;
use App\Models\OtpVerification;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use InvalidArgumentException;

class OtpService
{
    public const PURPOSE_LOGIN = 'login';

    public const PURPOSE_PASSWORD_RESET = 'password_reset';

    public const OK = 'ok';

    public const INVALID = 'invalid';

    public const EXPIRED = 'expired';

    public const LOCKED = 'locked';

    public const NOT_FOUND = 'not_found';

    /** Detik tersisa sebelum OTP boleh dikirim ulang (0 jika sudah boleh). */
    public function cooldownRemaining(User $user, string $purpose = self::PURPOSE_LOGIN): int
    {
        $terakhir = $user->otpVerifications()->where('purpose', $purpose)->latest('id')->first();
        if (! $terakhir || ! $terakhir->last_sent_at) {
            return 0;
        }

        $selesai = $terakhir->last_sent_at->copy()->addSeconds(config('otp.resend_cooldown_seconds'));

        return $selesai->isFuture() ? (int) now()->diffInSeconds($selesai, false) + 1 : 0;
    }

    public function sendLimitReached(User $user, string $purpose = self::PURPOSE_LOGIN): bool
    {
        return $user->otpVerifications()
            ->where('purpose', $purpose)
            ->where('created_at', '>=', now()->subHour())
            ->count() >= config('otp.max_sends_per_hour');
    }

    /**
     * Membuat OTP baru (kode lama yang belum dipakai dibatalkan) dan mengirimkannya lewat email.
     * Kode asli tidak pernah disimpan; hanya hash-nya.
     */
    public function issue(
        User $user,
        ?string $ip = null,
        string $purpose = self::PURPOSE_LOGIN,
    ): OtpVerification {
        $mailable = match ($purpose) {
            self::PURPOSE_LOGIN => SendOtpMail::class,
            self::PURPOSE_PASSWORD_RESET => SendPasswordResetOtpMail::class,
            default => throw new InvalidArgumentException('Purpose OTP tidak dikenali.'),
        };

        $user->otpVerifications()->where('purpose', $purpose)->whereNull('used_at')->delete();

        $kode = str_pad((string) random_int(0, 10 ** config('otp.length') - 1), config('otp.length'), '0', STR_PAD_LEFT);

        $otp = $user->otpVerifications()->create([
            'purpose' => $purpose,
            'code_hash' => Hash::make($kode),
            'expires_at' => now()->addMinutes(config('otp.ttl_minutes')),
            'last_sent_at' => now(),
            'ip_address' => $ip,
        ]);

        try {
            Mail::to($user->email)->send(new $mailable($user, $kode, config('otp.ttl_minutes')));
        } catch (\Throwable $exception) {
            $otp->delete();

            throw $exception;
        }

        return $otp;
    }

    /** Memeriksa kode. Kode yang benar langsung ditandai terpakai (sekali pakai). */
    public function verify(User $user, string $kode, string $purpose = self::PURPOSE_LOGIN): string
    {
        $otp = $user->otpVerifications()
            ->where('purpose', $purpose)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        if (! $otp) {
            return self::NOT_FOUND;
        }
        if ($otp->isExpired()) {
            return self::EXPIRED;
        }
        if ($otp->attempts >= config('otp.max_attempts')) {
            return self::LOCKED;
        }

        if (! Hash::check($kode, $otp->code_hash)) {
            $otp->increment('attempts');

            return $otp->attempts >= config('otp.max_attempts') ? self::LOCKED : self::INVALID;
        }

        $otp->update(['used_at' => now()]);

        return self::OK;
    }

    public function sisaPercobaan(User $user, string $purpose = self::PURPOSE_LOGIN): int
    {
        $otp = $user->otpVerifications()
            ->where('purpose', $purpose)
            ->whereNull('used_at')
            ->latest('id')
            ->first();

        return $otp ? max(0, config('otp.max_attempts') - $otp->attempts) : 0;
    }
}
