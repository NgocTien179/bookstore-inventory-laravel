<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class RegisterOtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $otp;
    public string $fullname;
    public int $expiresMinutes;

    public function __construct(string $otp, string $fullname, int $expiresMinutes = 5)
    {
        $this->otp = $otp;
        $this->fullname = $fullname;
        $this->expiresMinutes = $expiresMinutes;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Mã OTP xác nhận đăng ký tài khoản — Book Store',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.register-otp',
        );
    }
}
