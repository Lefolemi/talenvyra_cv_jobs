<?php

namespace App\Jobs;

use App\Enums\ApplicationStatus;
use App\Models\JobApplication;
use App\Services\CvParsingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class ProcessCvParsingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 120;

    public function __construct(
        public JobApplication $application
    ) {}

    public function handle(CvParsingService $parsingService): void
    {
        // Update status to processing
        $this->application->update([
            'status' => ApplicationStatus::REVIEWING ?? 'reviewing',
        ]);

        // Process PDF and save vector
        $parsingService->parseAndEmbed($this->application);

        // Update status to complete
        $this->application->update([
            'status' => ApplicationStatus::ACCEPTED ?? 'shortlisted',
        ]);
    }

    public function failed(Throwable $exception): void
    {
        // Handle job failure gracefully
        $this->application->update([
            'status' => ApplicationStatus::REJECTED ?? 'rejected',
        ]);
    }
}