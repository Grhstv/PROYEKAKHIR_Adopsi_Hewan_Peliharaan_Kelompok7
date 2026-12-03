<?php

return [
    // Matikan hanya untuk keperluan darurat/lokal. Default: aktif untuk semua role.
    'enabled' => env('OTP_ENABLED', true),

    'length' => 6,

    // Masa berlaku kode (menit).
    'ttl_minutes' => (int) env('OTP_TTL_MINUTES', 5),

    // Batas percobaan verifikasi per kode sebelum kode dikunci.
    'max_attempts' => (int) env('OTP_MAX_ATTEMPTS', 5),

    // Jeda minimal antar pengiriman ulang (detik).
    'resend_cooldown_seconds' => (int) env('OTP_RESEND_COOLDOWN', 60),

    // Batas jumlah pengiriman kode per akun dalam 1 jam.
    'max_sends_per_hour' => (int) env('OTP_MAX_SENDS_PER_HOUR', 5),
];
