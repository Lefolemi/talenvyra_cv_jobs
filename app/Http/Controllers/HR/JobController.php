<?php

namespace App\Http\Controllers\HR;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessCvParsingJob;
use App\Mail\ApplicationStatusUpdated;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\User;
use App\Services\CvParsingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Enum;
use Inertia\Inertia;

class JobController extends Controller
{
    /**
     * Executive Statistics & Pipeline Overview Page (HR/Dashboard)
     */
    public function dashboard()
    {
        $totalOpenRoles   = JobListing::where('status', 'published')->count();
        $rolesThisWeek    = JobListing::where('status', 'published')->where('created_at', '>=', now()->subWeek())->count();
        $totalApplicants  = JobApplication::count();
        $applicantsToday  = JobApplication::whereDate('created_at', today())->count();
        $pendingScreening = JobApplication::whereHas('parsedCv', fn ($q) => $q->where('parsing_status', 'pending'))
            ->orWhereDoesntHave('parsedCv')
            ->count();
        $highFitCount     = JobApplication::where('match_score', '>=', 70)->count();

        $pipeline = [
            'applied'   => $totalApplicants,
            'screening' => JobApplication::where('status', ApplicationStatus::SCREENING->value)->count(),
            'interview' => JobApplication::where('status', ApplicationStatus::INTERVIEW->value)->count(),
            'hired'     => JobApplication::where('status', ApplicationStatus::HIRED->value)->count(),
            'rejected'  => JobApplication::where('status', ApplicationStatus::REJECTED->value)->count(),
        ];

        $recentApplicants = JobApplication::with([
            'user:id,name',
            'jobListing:id,title',
        ])
            ->latest()
            ->take(6)
            ->get()
            ->map(function ($app) {
                $statusEnum = $app->status instanceof ApplicationStatus
                    ? $app->status
                    : ApplicationStatus::tryFrom((string) $app->status);

                return [
                    'id'           => $app->id,
                    'job_id'       => $app->job_listing_id,
                    'name'         => $app->user?->name ?? 'Candidate',
                    'role'         => $app->jobListing?->title ?? 'Role',
                    'status'       => $statusEnum?->value ?? (string) $app->status,
                    'status_label' => $statusEnum?->label() ?? ucfirst((string) $app->status),
                    'match_score'  => (float) ($app->match_score ?? 0),
                    'submitted_at' => $app->created_at?->diffForHumans() ?? 'Recently',
                ];
            });

        $pendingFilter = fn ($q) => $q->whereHas('parsedCv', fn ($p) => $p->where('parsing_status', 'pending'))
            ->orWhereDoesntHave('parsedCv');

        $tasks = JobListing::select(['id', 'title', 'department'])
            ->withCount([
                'applications as pending_count' => $pendingFilter,
            ])
            ->whereHas('applications', $pendingFilter)
            ->take(4)
            ->get()
            ->map(fn ($job) => [
                'id'     => $job->id,
                'title'  => "Run AI Screening for {$job->title}",
                'meta'   => "{$job->pending_count} pending CV(s) • {$job->department}",
                'job_id' => $job->id,
            ]);

        $screenedTotal = JobApplication::whereHas('parsedCv', fn ($q) => $q->where('parsing_status', 'completed'))->count();
        $avgMatchScore = round((float) JobApplication::where('match_score', '>', 0)->avg('match_score'), 0);
        $qualifiedRate = $screenedTotal > 0 ? round(($highFitCount / $screenedTotal) * 100) : 0;
        $processedRate = $totalApplicants > 0
            ? round((($pipeline['hired'] + $pipeline['rejected']) / $totalApplicants) * 100)
            : 0;

        $topDepartment = JobListing::select(['id', 'department'])
            ->withCount('applications')
            ->orderByDesc('applications_count')
            ->first();

        // Chart 1: AI Score Distribution Histogram
        $scoreDistribution = [
            [
                'label' => '<50%',
                'count' => JobApplication::where('match_score', '>', 0)->where('match_score', '<', 50)->count(),
            ],
            [
                'label' => '50–59%',
                'count' => JobApplication::whereBetween('match_score', [50, 59.99])->count(),
            ],
            [
                'label' => '60–69%',
                'count' => JobApplication::whereBetween('match_score', [60, 69.99])->count(),
            ],
            [
                'label' => '70–84%',
                'count' => JobApplication::whereBetween('match_score', [70, 84.99])->count(),
            ],
            [
                'label' => '85–100%',
                'count' => JobApplication::where('match_score', '>=', 85)->count(),
            ],
        ];

        // Chart 2: 7-Day Intake vs. Qualified Velocity
        $dailyTrend = collect(range(6, 0))->map(function ($daysAgo) {
            $date = now()->subDays($daysAgo);

            return [
                'date'      => $date->format('d M'),
                'total'     => JobApplication::whereDate('created_at', $date)->count(),
                'qualified' => JobApplication::whereDate('created_at', $date)->where('match_score', '>=', 70)->count(),
            ];
        })->values();

        // Chart 3: Screening Outcome Donut Breakdown
        $outcomes = [
            [
                'label' => 'High-Fit (≥70%)',
                'count' => $highFitCount,
                'color' => '#10b981',
            ],
            [
                'label' => 'Screened (<70%)',
                'count' => max(0, $screenedTotal - $highFitCount),
                'color' => '#6366f1',
            ],
            [
                'label' => 'Pending Queue',
                'count' => $pendingScreening,
                'color' => '#f59e0b',
            ],
            [
                'label' => 'Rejected / Pool',
                'count' => $pipeline['rejected'],
                'color' => '#cbd5e1',
            ],
        ];

        return Inertia::render('HR/Dashboard', [
            'kpis' => [
                'open_roles'        => $totalOpenRoles,
                'roles_this_week'   => $rolesThisWeek,
                'new_applicants'    => $totalApplicants,
                'applicants_today'  => $applicantsToday,
                'pending_screening' => $pendingScreening,
                'high_fit_count'    => $highFitCount,
            ],
            'pipeline'         => $pipeline,
            'recentApplicants' => $recentApplicants,
            'tasks'            => $tasks,
            'insights'         => [
                'avg_match_score' => $avgMatchScore,
                'qualified_rate'  => $qualifiedRate,
                'processed_rate'  => $processedRate,
                'top_department'  => $topDepartment?->department ?? 'Engineering',
                'top_dept_count'  => $topDepartment?->applications_count ?? 0,
            ],
            'charts'           => [
                'score_distribution' => $scoreDistribution,
                'daily_trend'        => $dailyTrend,
                'outcomes'           => $outcomes,
            ],
        ]);
    }

    /**
     * AI CV Screening & Ranking Workspace (HR/Screening/Index)
     */
    public function screening(Request $request)
    {
        $jobs = JobListing::select([
            'id', 'title', 'department', 'location', 'min_experience_years',
            'required_skills', 'description', 'status', 'created_at',
        ])
            ->withCount([
                'applications',
                'applications as pending_count' => fn ($q) => $q->whereHas('parsedCv', fn ($p) => $p->where('parsing_status', 'pending'))
                    ->orWhereDoesntHave('parsedCv'),
            ])
            ->latest()
            ->get();

        $selectedJobId = $request->query('job_id') ?? $jobs->first()?->id;
        $selectedJob = $selectedJobId
            ? JobListing::select([
                'id', 'title', 'department', 'location', 'description',
                'requirements', 'required_skills', 'min_experience_years', 'status',
            ])->find($selectedJobId)
            : null;

        $candidates = [];
        if ($selectedJob) {
            $candidates = JobApplication::with([
                'user:id,name,email',
                'parsedCv:id,job_application_id,parsing_status,extracted_data',
            ])
                ->where('job_listing_id', $selectedJob->id)
                ->orderByDesc('match_score')
                ->orderByDesc('created_at')
                ->get()
                ->map(fn ($app) => $this->formatApplication($app));
        }

        return Inertia::render('HR/Screening/Index', [
            'jobs'        => $jobs,
            'selectedJob' => $selectedJob,
            'candidates'  => $candidates,
            'statuses'    => collect(ApplicationStatus::cases())->map(fn ($case) => [
                'value' => $case->value,
                'label' => $case->label(),
            ]),
        ]);
    }

    /**
     * Live JSON progress endpoint polled by ScreeningProgressModal.vue
     */
    public function screeningProgress(JobListing $job)
    {
        $total = $job->applications()->count();

        $completed = $job->applications()
            ->whereHas('parsedCv', fn ($q) => $q->whereIn('parsing_status', ['completed', 'failed']))
            ->count();

        $failed = $job->applications()
            ->whereHas('parsedCv', fn ($q) => $q->where('parsing_status', 'failed'))
            ->count();

        $activeApp = $job->applications()
            ->with([
                'user:id,name',
                'parsedCv:id,job_application_id,parsing_status',
            ])
            ->where(function ($q) {
                $q->whereHas('parsedCv', fn ($p) => $p->where('parsing_status', 'pending'))
                  ->orWhereDoesntHave('parsedCv');
            })
            ->oldest('id')
            ->first()
            ?? $job->applications()->with(['user:id,name'])->latest('updated_at')->first();

        $ext = $activeApp?->resume_path ? pathinfo($activeApp->resume_path, PATHINFO_EXTENSION) : 'pdf';
        $currentFile = $activeApp
            ? Str::slug($activeApp->user?->name ?? 'candidate', '_') . '.' . ($ext ?: 'pdf')
            : 'Candidate_Batch.pdf';

        $percentage = $total > 0 ? (int) round(($completed / $total) * 100) : 100;

        return response()->json([
            'total'        => $total,
            'completed'    => $completed,
            'failed'       => $failed,
            'pending'      => max(0, $total - $completed),
            'percentage'   => $percentage,
            'is_done'      => $total === 0 || $completed >= $total,
            'current_file' => $currentFile,
            'current_user' => $activeApp?->user?->name ?? 'Candidate Batch',
        ]);
    }

    /**
     * Talent Pool & Accepted Roster (HR/TalentPool/Index)
     */
    public function talentPool()
    {
        $jobs = JobListing::where('status', 'published')
            ->latest()
            ->get(['id', 'title', 'department']);

        $mapProfile = function ($app) {
            $data = $this->formatApplication($app);
            $data['previous_job_id']    = $app->job_listing_id;
            $data['previous_job_title'] = $app->jobListing?->title ?? 'Previous Role';
            $data['archived_at']        = $app->updated_at?->toDateString();
            return $data;
        };

        $accepted = JobApplication::with([
            'user:id,name,email',
            'parsedCv:id,job_application_id,parsing_status,extracted_data',
            'jobListing:id,title',
        ])
            ->where('status', ApplicationStatus::HIRED->value)
            ->orderByDesc('updated_at')
            ->get()
            ->map($mapProfile);

        $rejected = JobApplication::with([
            'user:id,name,email',
            'parsedCv:id,job_application_id,parsing_status,extracted_data',
            'jobListing:id,title',
        ])
            ->where('status', ApplicationStatus::REJECTED->value)
            ->orderByDesc('updated_at')
            ->get()
            ->map($mapProfile);

        return Inertia::render('HR/TalentPool/Index', [
            'jobs'       => $jobs,
            'accepted'   => $accepted,
            'talentPool' => $rejected,
        ]);
    }

    public function store(Request $request, CvParsingService $parsingService)
    {
        $validated = $request->validate([
            'title'                => 'required|string|max:255',
            'department'           => 'nullable|string|max:120',
            'location'             => 'nullable|string|max:120',
            'description'          => 'required|string',
            'requirements'         => 'required|string',
            'required_skills'      => 'nullable|string',
            'min_experience_years' => 'required|integer|min:0|max:30',
        ]);

        $skillsArray = collect(explode(',', $validated['required_skills'] ?? ''))
            ->map(fn ($s) => trim($s))
            ->filter()
            ->values()
            ->all();

        $job = JobListing::create([
            'user_id'              => auth()->id(),
            'title'                => $validated['title'],
            'department'           => $validated['department'] ?? 'Engineering',
            'location'             => $validated['location'] ?? 'Jakarta / Remote',
            'description'          => $validated['description'],
            'requirements'         => $validated['requirements'],
            'required_skills'      => $skillsArray,
            'min_experience_years' => $validated['min_experience_years'],
            'status'               => 'published',
        ]);

        $parsingService->embedJobListing($job);

        return redirect()->route('hr.screening', ['job_id' => $job->id])
            ->with('success', 'Job published and vectorized with MPNet (768-dim).');
    }

    public function uploadCvs(Request $request, JobListing $job, CvParsingService $parsingService)
    {
        $request->validate([
            'cvs'   => 'required|array|min:1',
            'cvs.*' => 'required|file|mimes:pdf,docx|max:10240',
        ]);

        $this->ensureJobEmbedded($job, $parsingService);

        $queued = 0;
        foreach ($request->file('cvs') as $file) {
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $cleanName = Str::headline($originalName);
            $path = $file->store('cvs');

            $applicant = User::firstOrCreate(
                ['email' => Str::slug($originalName) . '.' . Str::random(5) . '@candidate.local'],
                [
                    'name'     => $cleanName,
                    'password' => Hash::make(Str::random(16)),
                ]
            );

            $application = JobApplication::create([
                'job_listing_id' => $job->id,
                'user_id'        => $applicant->id,
                'resume_path'    => $path,
                'status'         => ApplicationStatus::NEW->value,
                'match_score'    => 0,
            ]);

            $application->parsedCv()->create([
                'parsing_status' => 'pending',
                'raw_text'       => '',
                'extracted_data' => [],
            ]);

            $queued++;
        }

        return redirect()->route('hr.screening', ['job_id' => $job->id])
            ->with('success', "{$queued} CV(s) uploaded to queue. Click 'Run Batch Screening' to analyze and rank.");
    }

    /**
     * Run AI screening in batch across pending (or all) CVs for the selected job.
     */
    public function runBatchScreening(Request $request, JobListing $job, CvParsingService $parsingService)
    {
        $mode = $request->input('mode', 'pending'); // 'pending' | 'all'

        $this->ensureJobEmbedded($job, $parsingService);

        $query = JobApplication::with(['parsedCv', 'jobListing'])
            ->where('job_listing_id', $job->id);

        if ($mode === 'pending') {
            $query->where(function ($q) {
                $q->whereHas('parsedCv', fn ($p) => $p->whereIn('parsing_status', ['pending', 'failed']))
                  ->orWhereDoesntHave('parsedCv');
            });
        }

        $applications = $query->get();

        if ($applications->isEmpty()) {
            return back()->with('success', 'All CVs for this vacancy have already been screened.');
        }

        // If re-screening all, reset parsing_status to pending first so live progress polling tracks 0% -> 100%
        if ($mode === 'all') {
            foreach ($applications as $app) {
                if ($app->parsedCv) {
                    $app->parsedCv->update(['parsing_status' => 'pending']);
                }
            }
        }

        if ($applications->count() > 25) {
            foreach ($applications as $app) {
                ProcessCvParsingJob::dispatch($app);
            }

            return back()->with(
                'success',
                "Batch screening dispatched for {$applications->count()} CVs. Refresh shortly as workers complete."
            );
        }

        $processed = 0;
        foreach ($applications as $app) {
            $parsingService->parseAndEmbed($app);
            $currentStatus = $app->status instanceof ApplicationStatus ? $app->status->value : (string) $app->status;
            if ($currentStatus === ApplicationStatus::NEW->value) {
                $app->update(['status' => ApplicationStatus::SCREENING->value]);
            }
            $processed++;
        }

        return back()->with('success', "Batch AI screening completed for {$processed} CV(s).");
    }

    /**
     * Download/view the applicant's stored CV file.
     */
    public function downloadResume(JobApplication $application)
    {
        abort_unless($application->resume_path && Storage::exists($application->resume_path), 404);

        $ext = pathinfo($application->resume_path, PATHINFO_EXTENSION);
        $filename = Str::slug($application->user?->name ?? 'candidate') . "-cv.{$ext}";

        return Storage::download($application->resume_path, $filename);
    }

    /**
     * Re-assign a rejected candidate from the Talent Pool into another job opening
     * and re-score their stored CV against the new job.
     */
    public function reuseCandidate(Request $request, JobApplication $application, CvParsingService $parsingService)
    {
        $validated = $request->validate([
            'target_job_id' => ['required', 'exists:job_listings,id'],
        ]);

        $targetJob = JobListing::findOrFail($validated['target_job_id']);

        $alreadyInTarget = JobApplication::where('job_listing_id', $targetJob->id)
            ->where('user_id', $application->user_id)
            ->exists();

        if ($alreadyInTarget) {
            return back()->with('error', 'This candidate is already in the pipeline for that job.');
        }

        $this->ensureJobEmbedded($targetJob, $parsingService);

        $newApplication = JobApplication::create([
            'job_listing_id' => $targetJob->id,
            'user_id'        => $application->user_id,
            'resume_path'    => $application->resume_path,
            'status'         => ApplicationStatus::SCREENING->value,
            'match_score'    => 0,
        ]);

        $parsingService->parseAndEmbed($newApplication);

        return redirect()->route('hr.screening', ['job_id' => $targetJob->id])
            ->with('success', "{$application->user?->name} restored from Talent Pool and ranked for '{$targetJob->title}'.");
    }

    public function lookalikes(JobApplication $application)
    {
        $rows = DB::select("
            SELECT ja.id, u.name, pc.embedding::text AS vec
            FROM job_applications ja
            JOIN users u ON u.id = ja.user_id
            JOIN parsed_cvs pc ON pc.job_application_id = ja.id
            WHERE ja.job_listing_id = ?
              AND pc.embedding IS NOT NULL
        ", [$application->job_listing_id]);

        if (count($rows) < 2) {
            return response()->json(['neighbors' => []]);
        }

        $targetVec = null;
        $candidateIds = [];
        $candidateEmbeddings = [];
        $nameMap = [];

        foreach ($rows as $row) {
            $parsedVec = array_map('floatval', explode(',', trim($row->vec, '[]')));
            $nameMap[$row->id] = $row->name;
            if ((int) $row->id === (int) $application->id) {
                $targetVec = $parsedVec;
            }
            $candidateIds[] = (int) $row->id;
            $candidateEmbeddings[] = $parsedVec;
        }

        if (!$targetVec) {
            return response()->json(['neighbors' => []]);
        }

        $baseUrl = rtrim((string) env('NLP_API_URL', 'http://127.0.0.1:8001'), '/');
        $apiKey = (string) env('NLP_API_KEY', 'talenvyra-local-secret-2026');

        $response = Http::withHeaders(['X-API-Key' => $apiKey])
            ->post("{$baseUrl}/knn-lookalikes", [
                'target_embedding'     => $targetVec,
                'candidate_ids'        => $candidateIds,
                'candidate_embeddings' => $candidateEmbeddings,
                'k'                    => 4,
            ]);

        $neighbors = collect($response->json('neighbors', []))
            ->filter(fn ($n) => $n['application_id'] !== (int) $application->id)
            ->map(fn ($n) => [
                'id'             => $n['application_id'],
                'name'           => $nameMap[$n['application_id']] ?? 'Candidate',
                'similarity_pct' => $n['similarity_pct'],
            ])
            ->values();

        return response()->json(['neighbors' => $neighbors]);
    }

    public function updateStatus(Request $request, JobApplication $application)
    {
        $validated = $request->validate([
            'status' => ['required', new Enum(ApplicationStatus::class)],
        ]);

        $application->update(['status' => $validated['status']]);
        $application->loadMissing(['user:id,name,email', 'jobListing:id,title,department']);

        $email = $application->user?->email;
        $notifiableStatuses = [
            ApplicationStatus::SCREENING->value,
            ApplicationStatus::INTERVIEW->value,
            ApplicationStatus::HIRED->value,
            ApplicationStatus::REJECTED->value,
        ];

        $emailSent = false;
        if (
            $email
            && !str_ends_with($email, '@candidate.local')
            && in_array($validated['status'], $notifiableStatuses, true)
        ) {
            try {
                Mail::to($email)->send(new ApplicationStatusUpdated($application));
                $emailSent = true;
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $message = match ($validated['status']) {
            ApplicationStatus::HIRED->value    => 'Candidate marked as ACCEPTED.',
            ApplicationStatus::REJECTED->value => 'Candidate REJECTED and archived in the Talent Pool.',
            default                            => 'Candidate status updated.',
        };

        if ($emailSent) {
            $message .= ' Email notifikasi telah dikirim.';
        }

        return back()->with('success', $message);
    }

    private function ensureJobEmbedded(JobListing $job, CvParsingService $parsingService): void
    {
        $hasVector = DB::selectOne('SELECT embedding IS NOT NULL AS ready FROM job_listings WHERE id = ?', [$job->id]);
        if (!$hasVector || !$hasVector->ready) {
            $parsingService->embedJobListing($job);
        }
    }

    private function formatApplication(JobApplication $app): array
    {
        $extracted = $app->parsedCv?->extracted_data ?? [];
        $statusEnum = $app->status instanceof ApplicationStatus
            ? $app->status
            : ApplicationStatus::tryFrom((string) $app->status);

        return [
            'id'               => $app->id,
            'candidate_name'   => $app->user?->name ?? 'Uploaded CV',
            'candidate_email'  => $app->user?->email ?? '-',
            'status'           => $statusEnum?->value ?? (string) $app->status,
            'status_label'     => $statusEnum?->label() ?? ucfirst((string) $app->status),
            'match_score'      => (float) ($app->match_score ?? 0),
            'semantic_sim_pct' => $extracted['semantic_sim_pct'] ?? 0,
            'skill_coverage'   => isset($extracted['skill_coverage']) ? round($extracted['skill_coverage'] * 100, 1) : 0,
            'experience_years' => $extracted['experience_years'] ?? 0,
            'meets_min_exp'    => $extracted['meets_min_exp'] ?? false,
            'matched_skills'   => $extracted['matched_skills'] ?? [],
            'missing_skills'   => $extracted['missing_skills'] ?? [],
            'parsing_status'   => $app->parsedCv?->parsing_status ?? 'pending',
            'has_resume'       => (bool) $app->resume_path,
            'resume_path'      => $app->resume_path,
        ];
    }
}