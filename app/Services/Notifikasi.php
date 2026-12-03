<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Notification as NotificationFacade;

/** Pengiriman notifikasi yang tidak boleh menggagalkan proses utama (mis. SMTP bermasalah). */
class Notifikasi
{
    /** @param iterable<User>|User $penerima */
    public static function kirim(iterable|User $penerima, Notification $notifikasi): void
    {
        try {
            NotificationFacade::send($penerima, $notifikasi);
        } catch (\Throwable $e) {
            report($e);
        }
    }

    /** Seluruh admin dan petugas. */
    public static function staf()
    {
        return User::role(['admin', 'petugas'])->get();
    }
}
