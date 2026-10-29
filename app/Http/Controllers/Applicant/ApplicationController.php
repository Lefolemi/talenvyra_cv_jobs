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

        $applications = JobApplication::with('job')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return Inertia::render('Applicant/Dashboard', [
            'jobs' => $jobs,
            'applications' => $applications,
        ]);
    }

    /**
     * Handle incoming CV submission.
     */
    public function store(Request $request, JobListing $job): RedirectResponse
    {
        $request->validate([
            'resume' => ['required', 'file', 'mimes:pdf', 'max:5120'], // 5MB max PDF
        ]);

        // 1. Store CV privately inside storage/app/cvs
        $path = $request->file('resume')->store('cvs');

        // 2. Create Job Application record using ApplicationStatus enum
        $application = JobApplication::create([
            'job_id' => $job->id,
            'user_id' => Auth::id(),
            'resume_path' => $path,
            'status' => ApplicationStatus::NEW->value,
        ]);

        // 3. Dispatch background worker for CV parsing and vector embedding
        ProcessCvParsingJob::dispatch($application);

        return redirect()->back()->with('success', 'Application submitted successfully! Your CV is being processed.');
    }
}