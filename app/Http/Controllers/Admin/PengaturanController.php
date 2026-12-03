<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

/** Ringkasan pengaturan sistem (hanya admin) dan pintu masuk ke pengelolaan role & hak akses. */
class PengaturanController extends Controller
{
    public function index(): View
    {
        return view('admin.pengaturan.index', [
            'otp' => [
                'Status OTP login' => config('otp.enabled') ? 'Aktif untuk semua role' : 'Nonaktif',
                'Masa berlaku kode' => config('otp.ttl_minutes').' menit',
                'Batas percobaan verifikasi' => config('otp.max_attempts').' kali per kode',
                'Jeda kirim ulang' => config('otp.resend_cooldown_seconds').' detik',
                'Batas kirim per jam' => config('otp.max_sends_per_hour').' kali',
            ],
        ]);
    }
}
