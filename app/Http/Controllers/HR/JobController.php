<?php

namespace App\Http\Controllers\HR;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\User;
use App\Services\CvParsingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Enum;
use Inertia\Inertia;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $jobs = JobListing::withCount('applications')
            ->latest()
            ->get();

        $selectedJobId = $request->query('job_id') ?? $jobs->first()?->id;
        $selectedJob = $selectedJobId ? JobListing::find($selectedJobId) : null;

        $candidates = [];
        if ($selectedJob) {
            $candidates = JobApplication::with(['user', 'parsedCv'])
                ->where('job_listing_id', $selectedJob->id)
                ->orderByDesc('match_score')
                ->get()
                ->map(function ($app) {
                    $extracted = $app->parsedCv?->extracted_data ?? [];
                    $statusValue = $app->status instanceof ApplicationStatus
                        ? $app->status->value
                        : (string) $app->status;

                    return [
                        'id'               => $app->id,
                        'candidate_name'   => $app->user?->name ?? 'Uploaded CV',
                        'candidate_email'  => $app->user?->email ?? '-',
                        'status'           => $statusValue,
                        'match_score'      => (float) ($app->match_score ?? 0),
                        'semantic_sim_pct' => $extracted['semantic_sim_pct'] ?? 0,
                        'skill_coverage'   => isset($extracted['skill_coverage']) ? round($extracted['skill_coverage'] * 100, 1) : 0,
                        'experience_years' => $extracted['experience_years'] ?? 0,
                        'meets_min_exp'    => $extracted['meets_min_exp'] ?? false,
                        'matched_skills'   => $extracted['matched_skills'] ?? [],
                        'missing_skills'   => $extracted['missing_skills'] ?? [],
                        'parsing_status'   => $app->parsedCv?->parsing_status ?? 'pending',
                        'resume_path'      => $app->resume_path,
                    ];
                });
        }

        return Inertia::render('HR/Dashboard', [
            'jobs'        => $jobs,
            'selectedJob' => $selectedJob,
            'candidates'  => $candidates,
            'statuses'    => collect(ApplicationStatus::cases())->map(fn ($case) => [
                'value' => $case->value,
                'label' => $case->label(),
            ]),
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
            'status'               => 'published', // Matches Applicant Portal filter
        ]);

        $parsingService->embedJobListing($job);

        return redirect()->route('hr.dashboard', ['job_id' => $job->id])
            ->with('success', 'Job published and vectorized with MPNet (768-dim).');
    }

    public function uploadCvs(Request $request, JobListing $job, CvParsingService $parsingService)
    {
        $request->validate([
            'cvs'   => 'required|array|min:1',
            'cvs.*' => 'required|file|mimes:pdf,docx|max:10240',
        ]);

        $hasVector = DB::selectOne('SELECT embedding IS NOT NULL AS ready FROM job_listings WHERE id = ?', [$job->id]);
        if (!$hasVector || !$hasVector->ready) {
            $parsingService->embedJobListing($job);
        }

        $processed = 0;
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
                'user_id'     => $applicant->id,
                'resume_path' => $path,
                'status'      => ApplicationStatus::NEW->value,
            ]);

            $parsingService->parseAndEmbed($application);
            $processed++;
        }

        return redirect()->route('hr.dashboard', ['job_id' => $job->id])
            ->with('success', "{$processed} CV(s) parsed, vectorized, and ranked.");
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

        return back()->with('success', 'Candidate status updated.');
    }
}