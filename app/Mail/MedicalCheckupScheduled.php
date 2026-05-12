<?php

namespace App\Mail;

use App\Models\MedicalCheckup;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MedicalCheckupScheduled extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 60;
    public array $backoff = [10, 60, 300];

    public function __construct(public MedicalCheckup $mcu) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: '🏥 Jadwal Medical Check Up — ' . ($this->mcu->application->job->title ?? 'Rekrutmen'));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.mcu-scheduled');
    }
}
