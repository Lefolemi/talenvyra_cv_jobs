<?php

namespace App\Services;

use App\Enums\ApplicationStatus;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\ParsedCv;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class CvParsingService
{
    private string $baseUrl;
    private string $apiKey;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('services.nlp.url', env('NLP_API_URL', 'http://127.0.0.1:8001')), '/');
        $this->apiKey = (string) config('services.nlp.key', env('NLP_API_KEY', 'talenvyra-local-secret-2026'));
    }

    /**
     * Generate and store a 768-dimensional MPNet embedding for a JobListing.
     */
    public function embedJobListing(JobListing $job): void
    {
        $fullText = trim("{$job->title}\n{$job->description}\n{$job->requirements}");

        $response = Http::withHeaders(['X-API-Key' => $this->apiKey])
            ->timeout(30)
            ->post("{$this->baseUrl}/embed", [
                'text' => $fullText,
            ]);

        if ($response->failed()) {
            throw new Exception("Failed to embed job listing: " . $response->body());
        }

        $embedding = $response->json('embedding');
        $vectorString = '[' . implode(',', $embedding) . ']';

        DB::statement('UPDATE job_listings SET embedding = ?::vector WHERE id = ?', [
            $vectorString,
            $job->id,
        ]);
    }

    /**
     * Process an application's CV file (PDF/DOCX) via FastAPI, store 768-dim embedding,
     * and compute the Hybrid Score against the target JobListing.
     */
    public function parseAndEmbed(JobApplication $application): ParsedCv
    {
        $application->loadMissing('jobListing');
        $job = $application->job;

        $filePath = Storage::path($application->resume_path);

        if (!file_exists($filePath)) {
            throw new Exception("Resume file not found at path: {$filePath}");
        }

        // 1. Send file path + job criteria to local FastAPI service (PyMuPDF/DOCX + Regex + MPNet)
        $response = Http::withHeaders(['X-API-Key' => $this->apiKey])
            ->timeout(60)
            ->post("{$this->baseUrl}/process-cv", [
                'file_path'       => $filePath,
                'required_skills' => $job?->required_skills ?? [],
                'min_years'       => $job?->min_experience_years ?? 0,
            ]);

        if ($response->failed()) {
            ParsedCv::updateOrCreate(
                ['job_application_id' => $application->id],
                ['parsing_status' => 'failed']
            );
            throw new Exception("NLP Microservice error: " . $response->body());
        }

        $payload = $response->json();
        $rawText = $payload['raw_text'] ?? '';
        $extractedData = $payload['extracted_data'] ?? [];
        $extractedData['parsed_at'] = now()->toDateTimeString();

        $embeddingArray = $payload['embedding'] ?? [];
        $vectorString = '[' . implode(',', $embeddingArray) . ']';

        // 2. Save raw text and structured JSON extraction
        $parsedCv = ParsedCv::updateOrCreate(
            ['job_application_id' => $application->id],
            [
                'raw_text'       => $rawText,
                'extracted_data' => $extractedData,
                'parsing_status' => 'completed',
            ]
        );

        // 3. Persist 768-dimensional vector into PostgreSQL pgvector column
        if (!empty($embeddingArray)) {
            DB::statement('UPDATE parsed_cvs SET embedding = ?::vector WHERE id = ?', [
                $vectorString,
                $parsedCv->id,
            ]);
        }

        // 4. Calculate Cosine Similarity via pgvector & apply Hybrid Score formula
        $this->calculateAndSaveHybridScore($application, $extractedData);

        return $parsedCv->fresh();
    }

    /**
     * Hybrid Weighted Score:
     * 60% MPNet Cosine Similarity + 40% Rule-Based Skill Coverage,
     * multiplied by 0.7x if minimum years of experience requirement is not met.
     */
    public function calculateAndSaveHybridScore(JobApplication $application, array $extractedData): float
    {
        $row = DB::selectOne("
            SELECT 1 - (pc.embedding <=> jl.embedding) AS cosine_sim
            FROM parsed_cvs pc
            JOIN job_applications ja ON ja.id = pc.job_application_id
            JOIN job_listings jl ON jl.id = ja.job_listing_id
            WHERE ja.id = ?
              AND pc.embedding IS NOT NULL
              AND jl.embedding IS NOT NULL
        ", [$application->id]);

        $semScore = $row ? max(0.0, (float) $row->cosine_sim) : 0.0;
        $skillCoverage = (float) ($extractedData['skill_coverage'] ?? 0.0);
        $expMultiplier = ($extractedData['meets_min_exp'] ?? true) ? 1.0 : 0.7;

        $hybridPct = round((((0.60 * $semScore) + (0.40 * $skillCoverage)) * $expMultiplier) * 100, 2);

        $extractedData['semantic_sim_pct'] = round($semScore * 100, 2);
        $extractedData['hybrid_score_pct'] = $hybridPct;

        ParsedCv::where('job_application_id', $application->id)->update([
            'extracted_data' => json_encode($extractedData),
        ]);

        $application->update([
            'match_score' => $hybridPct,
            'status'      => ApplicationStatus::SCREENING->value,
        ]);

        return $hybridPct;
    }
}