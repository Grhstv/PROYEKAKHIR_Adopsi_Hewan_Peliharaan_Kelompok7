<?php

namespace App\Notifications;

use App\Models\PengajuanPenjual;
use Illuminate\Notifications\Notification;

class StatusPengajuanPenjualNotification extends Notification
{
    public function __construct(public PengajuanPenjual $application) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $disetujui = $this->application->status === PengajuanPenjual::DISETUJUI;

        return [
            'jenis' => 'status_permohonan_penjual',
            'judul' => $disetujui ? 'Akun penjual disetujui' : 'Permohonan penjual ditolak',
            'pesan' => $disetujui
                ? 'Akun Anda sekarang dapat memasang dan mengelola iklan hewan.'
                : 'Permohonan belum disetujui. Periksa catatan admin untuk mengetahui alasannya.',
            'catatan' => $this->application->catatan_admin,
            'url' => $disetujui ? route('penjual.hewan.index') : route('penjual.permohonan.index'),
        ];
    }
}
