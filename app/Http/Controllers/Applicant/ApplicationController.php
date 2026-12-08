<?php

namespace App\Http\Controllers\Applicant;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessCvParsingJob;
use App\Models\JobApplication;
use App\Models\JobListing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class ApplicationController extends Controller
{
    /**
     * Display the applicant portal with active job listings and existing applications.
     */
    public function index(): Response
    {
        $jobs = JobListing::where('status', 'published')
            ->latest()
            ->get();

        $applications = JobApplication::with(['jobListing', 'parsedCv'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get()
            ->map(function ($app) {
                $statusEnum = $app->status instanceof ApplicationStatus
                    ? $app->status
                    : ApplicationStatus::tryFrom((string) $app->status);

                return [
                    'id'               => $app->id,
                    'job_id'           => $app->job_listing_id,
                    'job'              => $app->jobListing,
                    'status'           => $statusEnum?->value ?? (string) $app->status,
                    'status_label'     => $statusEnum?->label() ?? ucfirst((string) $app->status),
                    'match_score'      => $app->match_score,
                    'parsing_status'   => $app->parsedCv?->parsing_status ?? 'pending',
                    'matched_skills'   => $app->parsedCv?->extracted_data['matched_skills'] ?? [],
                    'experience_years' => $app->parsedCv?->extracted_data['experience_years'] ?? null,
                    'created_at'       => $app->created_at?->toDateTimeString(),
                ];
            });

        return Inertia::render('Applicant/Dashboard', [
            'jobs'         => $jobs,
            'applications' => $applications,
        ]);
    }

    /**
     * Handle incoming CV submission (PDF or DOCX).
     */
    public function store(Request $request, JobListing $job): RedirectResponse
    {
        if ($job->status !== 'published') {
            return redirect()->back()->with('error', 'This job posting is no longer accepting applications.');
        }

        // Prevent duplicate applications to the same job listing
        $alreadyApplied = JobApplication::where('job_listing_id', $job->id)
            ->where('user_id', Auth::id())
            ->exists();

        if ($alreadyApplied) {
            return redirect()->back()->with('error', 'You have already applied for this position.');
        }

        $request->validate([
            'resume' => ['required', 'file', 'mimes:pdf,docx', 'max:10240'], // 10MB max PDF or DOCX
        ]);

        // 1. Store CV privately inside storage/app/cvs
        $path = $request->file('resume')->store('cvs');

        // 2. Create Job Application record using ApplicationStatus enum
        $application = JobApplication::create([
            'job_listing_id' => $job->id,
            'user_id'        => Auth::id(),
            'resume_path'    => $path,
            'status'         => ApplicationStatus::NEW->value,
            'match_score'    => 0,
        ]);

        // 3. Create pending ParsedCv record so HRD immediately sees it in the batch screening queue
        $application->parsedCv()->create([
            'parsing_status' => 'pending',
            'raw_text'       => '',
            'extracted_data' => [],
        ]);

        // 4. Dispatch background worker for CV parsing and 768-dim MPNet embedding
        ProcessCvParsingJob::dispatch($application);

        return redirect()->back()->with('success', 'Application submitted successfully! Your CV is queued for HR review.');
    }
}