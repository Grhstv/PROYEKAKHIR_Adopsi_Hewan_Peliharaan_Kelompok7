<?php

namespace App\Notifications;

use App\Models\PengajuanPenjual;
use Illuminate\Notifications\Notification;

class PengajuanPenjualBaruNotification extends Notification
{
    public function __construct(public PengajuanPenjual $application) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'jenis' => 'permohonan_penjual',
            'judul' => 'Permohonan penjual baru',
            'pesan' => $this->application->user->name.' mengajukan verifikasi sebagai penjual.',
            'url' => route('admin.pengajuan-penjual.show', $this->application),
        ];
    }
}
