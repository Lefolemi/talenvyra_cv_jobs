<?php

namespace Database\Seeders;

use App\Models\JobListing;
use App\Models\User;
use Illuminate\Database\Seeder;

class JobListingSeeder extends Seeder
{
    public function run(): void
    {
        // Find an HR/Admin user to associate as the creator
        $hrUser = User::first();

        if (!$hrUser) {
            return;
        }

        $jobs = [
            [
                'title' => 'Senior Full Stack Engineer (Laravel & Vue 3)',
                'department' => 'Engineering',
                'location' => 'Remote',
                'description' => 'We are seeking an experienced Full Stack Developer to build enterprise SaaS applications. You will work with Laravel 12, Vue 3, Inertia.js, and PostgreSQL pgvector pipelines.',
                'requirements' => '5+ years experience with PHP/Laravel, Vue.js, PostgreSQL, Docker, and REST API design.',
                'status' => 'published',
            ],
            [
                'title' => 'AI / NLP Data Scientist',
                'department' => 'AI Research',
                'location' => 'Jakarta, ID / Hybrid',
                'description' => 'Join our AI team to fine-tune open-source LLMs and Sentence-Transformer embedding models for CV parsing and semantic document retrieval.',
                'requirements' => 'Strong experience with Python, PyTorch, HuggingFace transformers, vector databases (pgvector), and semantic search optimization.',
                'status' => 'published',
            ],
            [
                'title' => 'Talent Acquisition Manager',
                'department' => 'Human Resources',
                'location' => 'On-site',
                'description' => 'Lead candidate sourcing, screening workflows, and interview processes utilizing our automated AI screening platform.',
                'requirements' => '3+ years HR experience in tech recruitment, talent pipeline management, and ATS platforms.',
                'status' => 'published',
            ],
        ];

        foreach ($jobs as $job) {
            JobListing::create(array_merge($job, ['user_id' => $hrUser->id]));
        }
    }
}