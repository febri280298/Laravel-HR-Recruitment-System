<?php

namespace App\Mail;

use App\Models\Interview;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InterviewScheduled extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 60;
    public array $backoff = [10, 60, 300];

    public function __construct(public Interview $interview) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: '📅 Undangan Interview — ' . ($this->interview->application->job->title ?? 'Posisi'));
    }

    public function content(): Content
    {
        return new Content(view: 'emails.interview-scheduled');
    }
}
