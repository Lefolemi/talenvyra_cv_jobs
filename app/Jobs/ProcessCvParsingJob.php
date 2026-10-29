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
use Illuminate\Support\Facades\Log;
use Throwable;

class ProcessCvParsingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 1;
    public int $timeout = 60;

    public function __construct(
        public JobApplication $application
    ) {}

    public function handle(CvParsingService $parsingService): void
    {
        Log::info("ProcessCvParsingJob [START] for Application #{$this->application->id}");

        // 1. Update status to screening
        $this->application->update([
            'status' => ApplicationStatus::SCREENING,
        ]);

        // 2. Process PDF and save vector embedding
        Log::info("ProcessCvParsingJob [PARSING] Invoking CvParsingService for resume: {$this->application->resume_path}");
        
        $parsingService->parseAndEmbed($this->application);

        Log::info("ProcessCvParsingJob [COMPLETE] Application #{$this->application->id} successfully processed.");
    }

    public function failed(Throwable $exception): void
    {
        Log::error("ProcessCvParsingJob [FAILED] Application #{$this->application->id}: " . $exception->getMessage(), [
            'trace' => $exception->getTraceAsString()
        ]);

        $this->application->update([
            'status' => ApplicationStatus::REJECTED,
        ]);
    }
}