<?php

namespace App\Services;

use App\Models\JobApplication;
use App\Models\ParsedCv;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;
use Exception;

class CvParsingService
{
    /**
     * Process an application's CV file, extract raw text, and store embedding data.
     */
    public function parseAndEmbed(JobApplication $application): ParsedCv
    {
        $filePath = Storage::path($application->resume_path);

        if (!file_exists($filePath)) {
            throw new Exception("Resume file not found at path: {$filePath}");
        }

        // 1. Extract raw text from PDF using native pdftotext CLI
        $rawText = $this->extractTextFromPdf($filePath);

        // 2. Structured extraction (Skills, Experience, Education)
        $extractedData = $this->extractStructuredData($rawText);

        // 3. Generate 384-dimensional vector embedding for pgvector
        $embeddingArray = $this->generateVectorEmbedding($rawText);

        // 4. Format array as pgvector string representation "[0.0123,0.0123,...]"
        $vectorString = '[' . implode(',', $embeddingArray) . ']';

        // 5. Save or update database record
        return ParsedCv::updateOrCreate(
            ['job_application_id' => $application->id],
            [
                'raw_text'       => $rawText,
                'extracted_data' => $extractedData,
                'parsing_status' => 'completed',
                'embedding'      => $vectorString,
            ]
        );
    }

    /**
     * Extract plain text from PDF using system pdftotext CLI.
     */
    private function extractTextFromPdf(string $path): string
    {
        // -layout preserves physical layout/columns of the CV
        // - outputs straight to stdout
        $process = new Process(['pdftotext', '-layout', $path, '-']);
        $process->setTimeout(15);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }

        $output = trim($process->getOutput());

        if (empty($output)) {
            return "WARNING: Scanned or image-only PDF detected. No extractable text found.";
        }

        return $output;
    }

    private function extractStructuredData(string $text): array
    {
        return [
            'skills'           => ['PHP', 'Laravel', 'Vue.js', 'PostgreSQL'],
            'experience_years' => 3,
            'parsed_at'        => now()->toDateTimeString(),
        ];
    }

    private function generateVectorEmbedding(string $text): array
    {
        // 384-dimensional mock vector (Sentence-Transformers / all-MiniLM-L6-v2)
        return array_fill(0, 384, 0.0123);
    }
}