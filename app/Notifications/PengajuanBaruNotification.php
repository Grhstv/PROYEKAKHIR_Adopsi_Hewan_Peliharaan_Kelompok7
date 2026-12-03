<?php

namespace App\Notifications;

use App\Models\Adopsi;
use Illuminate\Notifications\Notification;

class PengajuanBaruNotification extends Notification
{
    public function __construct(public Adopsi $adopsi) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $url = $this->adopsi->pemilik_id !== null
            ? route('pemilik.pengajuan.show', $this->adopsi)
            : route('admin.pengajuan.index');

        return [
            'judul' => 'Pengajuan baru untuk '.$this->adopsi->hewan->nama,
            'pesan' => $this->adopsi->user->name.' mengajukan '.($this->adopsi->hewan->tipe_iklan === 'berbayar' ? 'pembelian' : 'adopsi gratis').' hewan ini.',
            'url' => $url,
            'adopsi_id' => $this->adopsi->id,
        ];
    }
}
