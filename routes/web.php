<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Applicant\ApplicationController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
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
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'store'])->name('applications.store');

    // --- APPLICANT PORTAL WORKSPACE ---
    Route::middleware(['can:applicant-workspace'])->prefix('applicant')->name('applicant.')->group(function () {
        Route::get('/dashboard', [ApplicationController::class, 'index'])->name('dashboard');
    });

    // --- HR / RECRUITER WORKSPACE ---
    Route::middleware(['can:recruiter-workspace'])->prefix('hr')->name('hr.')->group(function () {
        Route::get('/dashboard', function () {
            return Inertia::render('HR/Dashboard');
        })->name('dashboard');
    });

    // Profile Settings Routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';