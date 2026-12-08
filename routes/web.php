<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Applicant\ApplicationController;
use App\Http\Controllers\HR\JobController;
use App\Models\JobListing;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin'       => Route::has('login'),
        'canRegister'    => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion'     => PHP_VERSION,
        'featuredJobs'   => JobListing::where('status', 'published')
            ->latest()
            ->take(6)
            ->get([
                'id',
                'title',
                'department',
                'location',
                'description',
                'required_skills',
                'min_experience_years',
            ]),
    ]);
});

// Shared Authenticated Routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Dynamic Role-Based Landing Switcher
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->hasRole('recruiter', 'admin')) {
            return redirect()->route('hr.dashboard');
        }

        return redirect()->route('applicant.dashboard');
    })->name('dashboard');

    // Job Application Submission Route
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])
        ->name('applications.store');

    // --- APPLICANT PORTAL WORKSPACE ---
    Route::middleware(['can:applicant-workspace'])->prefix('applicant')->name('applicant.')->group(function () {
        Route::get('/dashboard', [ApplicationController::class, 'index'])
            ->name('dashboard');
    });

    // --- HR / RECRUITER WORKSPACE ---
    Route::middleware(['can:recruiter-workspace'])->prefix('hr')->name('hr.')->group(function () {
        Route::get('/dashboard', [JobController::class, 'index'])
            ->name('dashboard');
        Route::post('/jobs', [JobController::class, 'store'])
            ->name('jobs.store');
        Route::post('/jobs/{job}/upload-cvs', [JobController::class, 'uploadCvs'])
            ->name('jobs.upload-cvs');
        Route::post('/jobs/{job}/run-screening', [JobController::class, 'runBatchScreening'])
            ->name('jobs.run-screening');
        Route::get('/applications/{application}/resume', [JobController::class, 'downloadResume'])
            ->name('applications.resume');
        Route::get('/applications/{application}/lookalikes', [JobController::class, 'lookalikes'])
            ->name('applications.lookalikes');
        Route::patch('/applications/{application}/status', [JobController::class, 'updateStatus'])
            ->name('applications.status');
        Route::post('/applications/{application}/reuse', [JobController::class, 'reuseCandidate'])
            ->name('applications.reuse');
    });

    // Profile Settings Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';