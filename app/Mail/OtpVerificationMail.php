<?php
namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OtpVerificationMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 30;
    public array $backoff = [10, 30, 60];

    public function __construct(public string $otp, public string $name = '') {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: '🔐 Kode Verifikasi RecruitSys — ' . $this->otp);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.otp-verification');
    }
}
