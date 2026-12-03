<?php

namespace App\Notifications;

use App\Models\Adopsi;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Untuk adopter: petugas memberi catatan pada pengajuan yang masih menunggu. */
class CatatanPengajuanNotification extends Notification
{
    public function __construct(public Adopsi $adopsi) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Catatan baru pada pengajuan '.$this->adopsi->hewan->nama)
            ->greeting('Halo '.$notifiable->name.',')
            ->line('Petugas memberikan catatan pada pengajuan adopsi Anda:')
            ->line($this->adopsi->catatan_admin)
            ->action('Lihat pengajuan saya', url('/adopsi-saya'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'judul'     => 'Catatan dari petugas',
            'pesan'     => 'Pengajuan '.$this->adopsi->hewan->nama.': '.$this->adopsi->catatan_admin,
            'adopsi_id' => $this->adopsi->id,
        ];
    }
}
