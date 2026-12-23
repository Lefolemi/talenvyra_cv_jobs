<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that is loaded on the first page visit.
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determine the current asset version.
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();

        $locale = session('locale', config('app.locale', 'en'));
        if (! in_array($locale, ['en', 'id'], true)) {
            $locale = 'en';
        }
        app()->setLocale($locale);

        $translationPath = lang_path("{$locale}.json");
        $translations = file_exists($translationPath)
            ? json_decode(file_get_contents($translationPath), true) ?? []
            : [];

        return [
            ...parent::share($request),
            'locale' => $locale,
            'translations' => $translations,
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'roles' => $user->roles->pluck('name'),
                    'is_recruiter' => $user->hasRole('recruiter', 'admin'),
                    'is_applicant' => $user->hasRole('applicant'),
                ] : null,
            ],
        ];
    }
}