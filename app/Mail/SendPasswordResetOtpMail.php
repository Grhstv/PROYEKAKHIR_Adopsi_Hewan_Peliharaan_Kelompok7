<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendPasswordResetOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public User $user, public string $kode, public int $menit) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Kode OTP pemulihan kata sandi PetHaven');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.password-reset-otp');
    }
}
