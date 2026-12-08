<?php

namespace App\Http\Controllers\Applicant;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobListing;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Split-View Job Board & Career Portal (Applicant/Jobs/Index)
     */
    public function index()
    {
        $jobs = JobListing::where('status', 'published')
            ->latest()
            ->get()
            ->map(function ($job) {
                return [
                    'id'                   => $job->id,
                    'title'                => $job->title,
                    'department'           => $job->department ?? 'General',
                    'location'             => $job->location ?? 'Jakarta / Remote',
                    'employment_type'      => $job->employment_type ?? 'Full-Time',
                    'work_mode'            => str_contains(strtolower($job->location ?? ''), 'remote') ? 'Remote' : 'Onsite',
                    'description'          => $job->description,
                    'requirements'         => $job->requirements,
                    'required_skills'      => $job->required_skills ?? [],
                    'min_experience_years' => (int) ($job->min_experience_years ?? 0),
                    'posted_ago'           => $job->created_at?->diffForHumans() ?? 'Recently',
                ];
            });

        $appliedJobIds = auth()->check()
            ? JobApplication::where('user_id', auth()->id())->pluck('job_listing_id')->all()
            : [];

        return Inertia::render('Applicant/Jobs/Index', [
            'jobs'          => $jobs,
            'appliedJobIds' => $appliedJobIds,
        ]);
    }

    /**
     * Dedicated My Applications & Status Tracker Page (Applicant/Applications/Index)
     */
    public function applications()
    {
        $applications = JobApplication::with(['jobListing', 'parsedCv'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get()
            ->map(function ($app) {
                $statusEnum = $app->status instanceof ApplicationStatus
                    ? $app->status
                    : ApplicationStatus::tryFrom((string) $app->status);

                $extracted = $app->parsedCv?->extracted_data ?? [];

                return [
                    'id'               => $app->id,
                    'job_id'           => $app->job_listing_id,
                    'job_title'        => $app->jobListing?->title ?? 'Role',
                    'department'       => $app->jobListing?->department ?? 'Department',
                    'location'         => $app->jobListing?->location ?? 'Jakarta',
                    'status'           => $statusEnum?->value ?? (string) $app->status,
                    'status_label'     => $statusEnum?->label() ?? ucfirst((string) $app->status),
                    'match_score'      => (float) ($app->match_score ?? 0),
                    'parsing_status'   => $app->parsedCv?->parsing_status ?? 'pending',
                    'matched_skills'   => $extracted['matched_skills'] ?? [],
                    'applied_at'       => $app->created_at?->format('d M Y') ?? '-',
                    'applied_ago'      => $app->created_at?->diffForHumans() ?? 'Recently',
                    'has_resume'       => (bool) $app->resume_path,
                ];
            });

        return Inertia::render('Applicant/Applications/Index', [
            'applications' => $applications,
        ]);
    }
}