<?php

namespace App\Jobs;

use App\Mail\EnrollmentConfirmationMail;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class EnrollmentConfirmationJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $backoff = 10;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $email,
        public string $learnerName,
        public string $courseTitle) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Mail::to($this->email)->send(
            new EnrollmentConfirmationMail(
                $this->learnerName,
                $this->courseTitle
            ));
    }
}
