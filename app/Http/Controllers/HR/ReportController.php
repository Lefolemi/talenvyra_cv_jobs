<?php

namespace App\Http\Controllers\HR;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobListing;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Inertia\Inertia;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $dateFrom = $request->query('date_from');
        $dateTo   = $request->query('date_to');
        $jobId    = $request->query('job_id');
        $status   = $request->query('status', 'all');

        $jobs = JobListing::orderBy('title')->get(['id', 'title', 'department']);

        $applications = $this->buildQuery($dateFrom, $dateTo, $jobId, $status)
            ->get()
            ->map(function ($app) {
                $extracted = $app->parsedCv?->extracted_data ?? [];
                $statusEnum = $app->status instanceof ApplicationStatus
                    ? $app->status
                    : ApplicationStatus::tryFrom((string) $app->status);

                return [
                    'id'               => $app->id,
                    'candidate_name'   => $app->user?->name ?? 'Candidate',
                    'candidate_email'  => $app->user?->email ?? '-',
                    'job_title'        => $app->jobListing?->title ?? 'Role',
                    'department'       => $app->jobListing?->department ?? '-',
                    'status'           => $statusEnum?->value ?? (string) $app->status,
                    'status_label'     => $statusEnum?->label() ?? ucfirst((string) $app->status),
                    'match_score'      => (float) ($app->match_score ?? 0),
                    'semantic_sim_pct' => $extracted['semantic_sim_pct'] ?? 0,
                    'skill_coverage'   => isset($extracted['skill_coverage']) ? round($extracted['skill_coverage'] * 100, 1) : 0,
                    'experience_years' => $extracted['experience_years'] ?? 0,
                    'parsing_status'   => $app->parsedCv?->parsing_status ?? 'pending',
                    'applied_at'       => $app->created_at?->toDateString() ?? '-',
                    'updated_at'       => $app->updated_at?->toDateString() ?? '-',
                ];
            });

        $scored = $applications->where('match_score', '>', 0);

        return Inertia::render('HR/Reports/Index', [
            'applications' => $applications,
            'jobs'         => $jobs,
            'summary'      => [
                'total'     => $applications->count(),
                'screened'  => $applications->where('parsing_status', 'completed')->count(),
                'hired'     => $applications->where('status', ApplicationStatus::HIRED->value)->count(),
                'rejected'  => $applications->where('status', ApplicationStatus::REJECTED->value)->count(),
                'avg_score' => $scored->count() ? round((float) $scored->avg('match_score'), 1) : 0,
            ],
            'statuses'     => collect(ApplicationStatus::cases())->map(fn ($case) => [
                'value' => $case->value,
                'label' => $case->label(),
            ]),
            'filters'      => [
                'date_from' => $dateFrom,
                'date_to'   => $dateTo,
                'job_id'    => $jobId,
                'status'    => $status,
            ],
        ]);
    }

    public function exportCsv(Request $request)
    {
        $rows = $this->buildQuery(
            $request->query('date_from'),
            $request->query('date_to'),
            $request->query('job_id'),
            $request->query('status', 'all')
        )->get();

        $filename = 'talenvyra-laporan-' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF"); // UTF-8 BOM for Excel

            fputcsv($handle, [
                'ID', 'Candidate Name', 'Email', 'Job Position', 'Department',
                'Status', 'Hybrid Match (%)', 'Semantic MPNet (%)',
                'Skill Coverage (%)', 'Experience (Yrs)', 'Parsing Status',
                'Applied Date', 'Last Updated',
            ]);

            foreach ($rows as $app) {
                $extracted = $app->parsedCv?->extracted_data ?? [];
                $statusEnum = $app->status instanceof ApplicationStatus
                    ? $app->status
                    : ApplicationStatus::tryFrom((string) $app->status);

                fputcsv($handle, [
                    $app->id,
                    $app->user?->name ?? 'Candidate',
                    $app->user?->email ?? '-',
                    $app->jobListing?->title ?? 'Role',
                    $app->jobListing?->department ?? '-',
                    $statusEnum?->label() ?? ucfirst((string) $app->status),
                    (float) ($app->match_score ?? 0),
                    $extracted['semantic_sim_pct'] ?? 0,
                    isset($extracted['skill_coverage']) ? round($extracted['skill_coverage'] * 100, 1) : 0,
                    $extracted['experience_years'] ?? 0,
                    $app->parsedCv?->parsing_status ?? 'pending',
                    $app->created_at?->toDateString() ?? '-',
                    $app->updated_at?->toDateString() ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function exportPdf(Request $request)
    {
        $rows = $this->buildQuery(
            $request->query('date_from'),
            $request->query('date_to'),
            $request->query('job_id'),
            $request->query('status', 'all')
        )->get();

        return view('reports.applications-pdf', [
            'rows'      => $rows,
            'dateFrom'  => $request->query('date_from'),
            'dateTo'    => $request->query('date_to'),
            'printedAt' => now()->format('d M Y, H:i'),
        ]);
    }

    public function importCsv(Request $request)
    {
        $request->validate(['csv_file' => 'required|file|mimes:csv,txt|max:5120']);

        $handle = fopen($request->file('csv_file')->getRealPath(), 'r');
        fgetcsv($handle); // skip header

        $imported = 0;
        while (($line = fgetcsv($handle)) !== false) {
            if (count($line) < 3) continue;

            [$name, $email, $jobTitle] = array_map('trim', array_slice($line, 0, 3));
            $statusInput = strtolower(trim($line[3] ?? ApplicationStatus::NEW->value));
            $score = (float) ($line[4] ?? 0);

            $job = JobListing::where('title', 'ilike', $jobTitle)->first();
            if (!$job || !$email) continue;

            $user = User::firstOrCreate(
                ['email' => $email],
                ['name' => $name ?: 'Imported Candidate', 'password' => Hash::make(Str::random(16))]
            );

            $statusEnum = ApplicationStatus::tryFrom($statusInput) ?? ApplicationStatus::NEW;

            JobApplication::updateOrCreate(
                ['job_listing_id' => $job->id, 'user_id' => $user->id],
                ['status' => $statusEnum->value, 'match_score' => $score]
            );

            $imported++;
        }

        fclose($handle);

        return back()->with('success', "Successfully imported {$imported} application record(s).");
    }

    private function buildQuery(?string $dateFrom, ?string $dateTo, $jobId, string $status)
    {
        return JobApplication::query()
            ->with([
                'user:id,name,email',
                'jobListing:id,title,department',
                'parsedCv:id,job_application_id,parsing_status,extracted_data',
            ])
            ->when($dateFrom, fn ($q) => $q->whereDate('created_at', '>=', $dateFrom))
            ->when($dateTo, fn ($q) => $q->whereDate('created_at', '<=', $dateTo))
            ->when($jobId, fn ($q) => $q->where('job_listing_id', $jobId))
            ->when($status && $status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest('created_at');
    }
}