<?php

namespace App\Notifications;

use App\Models\PenitipanHewan;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Untuk admin/petugas: ada adopter yang menitipkan hewannya. */
class PenitipanBaruNotification extends Notification
{
    public function __construct(public PenitipanHewan $penitipan) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Penitipan hewan baru: '.$this->penitipan->nama)
            ->greeting('Halo '.$notifiable->name.',')
            ->line($this->penitipan->user->name.' menitipkan hewan "'.$this->penitipan->nama.'" untuk diadopsi.')
            ->action('Buka dashboard', url('/dashboard'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'judul'        => 'Penitipan hewan baru',
            'pesan'        => $this->penitipan->user->name.' menitipkan '.$this->penitipan->nama.' untuk diadopsi.',
            'penitipan_id' => $this->penitipan->id,
        ];
    }
}
