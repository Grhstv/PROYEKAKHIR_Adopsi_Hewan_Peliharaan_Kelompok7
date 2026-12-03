<?php

namespace App\Notifications;

use App\Models\Adopsi;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/** Untuk adopter: pengajuan disetujui atau ditolak. */
class StatusPengajuanNotification extends Notification
{
    public function __construct(public Adopsi $adopsi) {}

    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    private function pesan(): string
    {
        $nama = $this->adopsi->hewan->nama;

        return $this->adopsi->status === Adopsi::DISETUJUI
            ? "Selamat! Pengajuan adopsi {$nama} disetujui."
            : "Pengajuan adopsi {$nama} belum dapat disetujui.";
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)
            ->subject('Status pengajuan adopsi '.$this->adopsi->hewan->nama)
            ->greeting('Halo '.$notifiable->name.',')
            ->line($this->pesan());

        if ($this->adopsi->catatan_admin) {
            $mail->line('Catatan petugas: '.$this->adopsi->catatan_admin);
        }

        return $mail->action('Lihat pengajuan saya', url('/adopsi-saya'));
    }

    public function toArray(object $notifiable): array
    {
        return [
            'judul'     => $this->adopsi->status === Adopsi::DISETUJUI ? 'Pengajuan disetujui' : 'Pengajuan ditolak',
            'pesan'     => $this->pesan().($this->adopsi->catatan_admin ? ' Catatan: '.$this->adopsi->catatan_admin : ''),
            'adopsi_id' => $this->adopsi->id,
        ];
    }
}
