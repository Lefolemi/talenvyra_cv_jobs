<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Add structured requirements & 768-dim job description vector to job_listings
        Schema::table('job_listings', function (Blueprint $table) {
            $table->jsonb('required_skills')->nullable()->after('requirements');
            $table->integer('min_experience_years')->default(0)->after('required_skills');
        });
        DB::statement('ALTER TABLE job_listings ADD COLUMN embedding vector(768) NULL');

        // Upgrade parsed_cvs.embedding from 384 to 768 dimensions + add HNSW index
        DB::statement('ALTER TABLE parsed_cvs DROP COLUMN IF EXISTS embedding');
        DB::statement('ALTER TABLE parsed_cvs ADD COLUMN embedding vector(768) NULL');
        DB::statement('CREATE INDEX parsed_cvs_embedding_hnsw_idx ON parsed_cvs USING hnsw (embedding vector_cosine_ops)');
    }

    public function down(): void
    {
        DB::statement('DROP INDEX IF EXISTS parsed_cvs_embedding_hnsw_idx');
        DB::statement('ALTER TABLE parsed_cvs DROP COLUMN IF EXISTS embedding');
        DB::statement('ALTER TABLE parsed_cvs ADD COLUMN embedding vector(384) NULL');

        DB::statement('ALTER TABLE job_listings DROP COLUMN IF EXISTS embedding');
        Schema::table('job_listings', function (Blueprint $table) {
            $table->dropColumn(['required_skills', 'min_experience_years']);
        });
    }
};