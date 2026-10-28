<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);

        // 1. Super Admin bypasses all authorization checks
        Gate::before(function (User $user) {
            if ($user->hasRole('admin')) {
                return true;
            }
        });

        // 2. Gate for HR/Recruiter workspace access
        Gate::define('recruiter-workspace', function (User $user) {
            return $user->hasRole('recruiter', 'admin');
        });

        // 3. Gate for Applicant workspace access
        Gate::define('applicant-workspace', function (User $user) {
            return $user->hasRole('applicant');
        });
    }
}