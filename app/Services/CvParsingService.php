<?php

namespace App\Services;

use App\Models\JobApplication;
use App\Models\ParsedCv;
use Illuminate\Support\Facades\Storage;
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

        // 1. Extract raw text from PDF
        $rawText = $this->extractTextFromPdf($filePath);

        // 2. Mock structured extraction (Skills, Experience, Education)
        $extractedData = $this->extractStructuredData($rawText);

        // 3. Generate 384-dimensional vector embedding for pgvector
        $embeddingArray = $this->generateVectorEmbedding($rawText);

        // 4. Format array as pgvector string string representation "[0.0123,0.0123,...]"
        $vectorString = '[' . implode(',', $embeddingArray) . ']';

        // 5. Save to database
        return ParsedCv::create([
            'job_application_id' => $application->id,
            'raw_text'           => $rawText,
            'extracted_data'     => $extractedData,
            'parsing_status'     => 'completed',
            'embedding'          => $vectorString,
        ]);
    }

    private function extractTextFromPdf(string $path): string
    {
        // Placeholder for pdf-to-text parser (e.g., Smalot\PdfParser or pdftotext binary)
        return "Extracted raw CV content for candidate path: " . basename($path);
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
        // 384-dimensional zero/mock array (Matching Sentence-Transformers / all-MiniLM-L6-v2)
        return array_fill(0, 384, 0.0123);
    }
}