<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Enable pgvector extension on PostgreSQL
        DB::statement('CREATE EXTENSION IF NOT EXISTS vector');

        // 2. Job Listings Table (Created by HR / Recruiters)
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // HR manager who posted
            $table->string('title');
            $table->string('department')->nullable();
            $table->string('location')->default('Remote');
            $table->text('description');
            $table->text('requirements');
            $table->string('status')->default('published'); // draft, published, closed
            $table->timestamps();
        });

        // 3. Job Applications Table (Submitted by Applicants)
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_listing_id')->constrained('job_listings')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // Candidate
            $table->string('resume_path'); // Path to stored PDF
            $table->string('status')->default('submitted'); // submitted, screening, shortlisted, rejected
            $table->decimal('match_score', 5, 2)->nullable(); // NLP match score percentage
            $table->timestamps();
        });

        // 4. Parsed CVs Table (NLP JSON Extraction + Embeddings)
        Schema::create('parsed_cvs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_application_id')->constrained()->cascadeOnDelete();
            $table->longText('raw_text')->nullable();
            $table->jsonb('extracted_data')->nullable(); // Extracted Name, Skills, Experience, Education
            $table->string('parsing_status')->default('pending'); // pending, processing, completed, failed
            $table->timestamps();
        });

        // 5. Add vector column for semantic search using pgvector (384-dimensional embeddings)
        DB::statement('ALTER TABLE parsed_cvs ADD COLUMN embedding vector(384) NULL');
    }

    public function down(): void
    {
        Schema::dropIfExists('parsed_cvs');
        Schema::dropIfExists('job_applications');
        Schema::dropIfExists('job_listings');
    }
};