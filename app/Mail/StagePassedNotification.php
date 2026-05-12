<?php

namespace App\Mail;

use App\Models\Application;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class StagePassedNotification extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public int $tries   = 3;
    public int $timeout = 60;
    public array $backoff = [10, 60, 300];

    public function __construct(
        public Application $application,
        public string      $stageLabel,    // "Screening Dokumen" | "Pre Interview HR" | "Interview HR"
        public string      $nextStage,     // "Pre Interview HR" | "Interview User" | "Medical Check Up"
        public string      $bodyMessage,   // body custom dari HRD (override default)
        public string      $subjectLine,
    ) {}

    public function build()
    {
        return $this->subject($this->subjectLine)
            ->view('emails.stage-passed', [
                'application' => $this->application,
                'stageLabel'  => $this->stageLabel,
                'nextStage'   => $this->nextStage,
                'bodyMessage' => $this->bodyMessage,
            ]);
    }
}
