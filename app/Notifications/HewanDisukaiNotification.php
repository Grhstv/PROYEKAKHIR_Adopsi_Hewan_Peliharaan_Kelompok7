<?php

namespace App\Notifications;

use App\Models\Hewan;
use App\Models\User;
use Illuminate\Notifications\Notification;

class HewanDisukaiNotification extends Notification
{
    public function __construct(public Hewan $hewan, public User $pengguna) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'judul' => 'Hewanmu disukai',
            'pesan' => $this->pengguna->name.' menyukai '.$this->hewan->nama.'.',
            'url' => route('hewan.show', $this->hewan),
            'hewan_id' => $this->hewan->id,
        ];
    }
}
