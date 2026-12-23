<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Applicant\ApplicationController;
use App\Http\Controllers\Applicant\DashboardController as ApplicantDashboardController;
use App\Http\Controllers\HR\JobController;
use App\Http\Controllers\HR\ReportController;
use App\Http\Controllers\HR\TeamController;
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

// Language / Locale Switcher (Public - Guests & Authenticated Users)
Route::post('/locale/{locale}', function (string $locale) {
    if (in_array($locale, ['en', 'id'], true)) {
        session(['locale' => $locale]);
    }

    return back();
})->name('locale.switch');

// Shared Authenticated Routes
Route::middleware(['auth', 'verified'])->group(function () {

    // Dynamic Role-Based Landing Switcher
    Route::get('/dashboard', function () {
        $user = auth()->user();

        if ($user->hasRole('recruiter', 'admin')) {
            return redirect()->route('hr.dashboard');
        }

        return redirect()->route('applicant.jobs');
    })->name('dashboard');

    // Job Application Submission Route (Legacy Alias)
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])
        ->name('applications.store');

    // --- APPLICANT PORTAL WORKSPACE ---
    Route::middleware(['can:applicant-workspace'])->prefix('applicant')->name('applicant.')->group(function () {
        Route::get('/dashboard', [ApplicantDashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/jobs', [ApplicantDashboardController::class, 'index'])
            ->name('jobs');
        Route::get('/applications', [ApplicantDashboardController::class, 'applications'])
            ->name('applications');
        Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])
            ->name('jobs.apply');
    });

    // --- HR / RECRUITER WORKSPACE ---
    Route::middleware(['can:recruiter-workspace'])->prefix('hr')->name('hr.')->group(function () {
        Route::get('/dashboard', [JobController::class, 'dashboard'])
            ->name('dashboard');
        Route::get('/screening', [JobController::class, 'screening'])
            ->name('screening');
        Route::get('/talent-pool', [JobController::class, 'talentPool'])
            ->name('talent-pool');

        // HR Team & Role Management
        Route::get('/team', [TeamController::class, 'index'])
            ->name('team');
        Route::patch('/team/{user}/role', [TeamController::class, 'updateRole'])
            ->name('team.update-role');

        // Transactional Reports, CSV Import, & CSV/PDF Exports
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports');
        Route::get('/reports/export/csv', [ReportController::class, 'exportCsv'])
            ->name('reports.export.csv');
        Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])
            ->name('reports.export.pdf');
        Route::post('/reports/import', [ReportController::class, 'importCsv'])
            ->name('reports.import');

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
        Route::get('/jobs/{job}/screening-progress', [JobController::class, 'screeningProgress'])
            ->name('jobs.screening-progress');
    });

    // Profile Settings Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';