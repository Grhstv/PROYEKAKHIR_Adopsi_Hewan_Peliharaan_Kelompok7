<?php

namespace App\Notifications;

use App\Models\Adopsi;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Untuk admin/petugas dan pemilik: ada adopter yang mengajukan adopsi. */
class PengajuanBaruNotification extends Notification
{
    public function __construct(public Adopsi $adopsi) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Pengajuan adopsi baru: '.$this->adopsi->hewan->nama)
            ->greeting('Halo '.$notifiable->name.',')
            ->line($this->adopsi->user->name.' mengajukan adopsi untuk '.$this->adopsi->hewan->nama.'.')
            ->line('Nomor pengajuan: '.$this->adopsi->nomor)
            ->action('Buka dashboard', url('/dashboard'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'judul' => 'Pengajuan adopsi baru',
            'pesan' => $this->adopsi->user->name.' mengajukan adopsi untuk '.$this->adopsi->hewan->nama.'.',
            'adopsi_id' => $this->adopsi->id,
        ];
    }
}
