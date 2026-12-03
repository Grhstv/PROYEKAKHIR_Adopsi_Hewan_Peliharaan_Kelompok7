<?php

namespace App\Notifications;

use App\Models\PenitipanHewan;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Untuk pemilik: penitipan hewan disetujui atau ditolak petugas. */
class StatusPenitipanNotification extends Notification
{
    public function __construct(public PenitipanHewan $penitipan) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    private function pesan(): string
    {
        $nama = $this->penitipan->nama;

        return $this->penitipan->status === PenitipanHewan::DISETUJUI
            ? "Penitipan {$nama} disetujui dan kini tampil di katalog adopsi."
            : "Penitipan {$nama} belum dapat disetujui.";
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Status penitipan hewan '.$this->penitipan->nama)
            ->greeting('Halo '.$notifiable->name.',')
            ->line($this->pesan());

        if ($this->penitipan->catatan_petugas) {
            $mail->line('Catatan petugas: '.$this->penitipan->catatan_petugas);
        }

        return $mail->action('Lihat penitipan saya', url('/titip-hewan'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'judul'        => $this->penitipan->status === PenitipanHewan::DISETUJUI ? 'Penitipan disetujui' : 'Penitipan ditolak',
            'pesan'        => $this->pesan().($this->penitipan->catatan_petugas ? ' Catatan: '.$this->penitipan->catatan_petugas : ''),
            'penitipan_id' => $this->penitipan->id,
        ];
    }
}
