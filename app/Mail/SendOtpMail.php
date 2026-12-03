<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class SendOtpMail extends Mailable
{
    public function __construct(public User $user, public string $kode, public int $menit) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Kode OTP masuk PetHaven');
    }

    public function content(): Content
    {
        return new Content(view: 'emails.otp');
    }
}
