<?php

namespace App\Http\Controllers;

use App\Http\Requests\JobFilterRequest;
use App\Jobs\RunJobScraperJob;
use App\Models\Job;
use App\Services\JobScraperService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\StreamedResponse;

class JobController extends Controller
{
    /**
     * Dashboard: Job listing with filters and pagination.
     */
    public function index(JobFilterRequest $request)
    {
        $query = Job::query();

        if ($keyword = $request->input('keyword')) {
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('company', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        if ($company = $request->input('company')) {
            $query->where('company', 'like', "%{$company}%");
        }

        if ($source = $request->input('source')) {
            $query->where('source', $source);
        }

        if ($category = $request->input('category')) {
            $query->where('category', $category);
        }

        if ($fromDate = $request->input('from_date')) {
            $query->whereDate('date_posted', '>=', $fromDate);
        }

        if ($toDate = $request->input('to_date')) {
            $query->whereDate('date_posted', '<=', $toDate);
        }

        $jobs = $query->orderByDesc('date_posted')->orderByDesc('date_scraped')
            ->paginate(20)
            ->withQueryString();

        $sources = Job::select('source')->distinct()->pluck('source')->filter()->values();
        $companies = Job::select('company')->distinct()->pluck('company')->filter()->values();
        $categories = Job::select('category')->distinct()->pluck('category')->filter()->values();

        return view('jobs.index', compact('jobs', 'sources', 'companies', 'categories'));
    }

    /**
     * Run scraper synchronously via shell_exec.
     */
    public function runScraperNow(JobScraperService $scraperService)
    {
        try {
            $jobs = $scraperService->runScraper();
            $count = $scraperService->syncJobs($jobs);

            return redirect()
                ->route('jobs.index')
                ->with('status', "Scraper completed. {$count} jobs synced.");
        } catch (\Throwable $e) {
            Log::error('Job scraper failed', ['exception' => $e]);

            return redirect()
                ->route('jobs.index')
                ->withErrors(['scraper' => 'Scraper failed: ' . $e->getMessage()]);
        }
    }

    /**
     * Dispatch queued scraper.
     */
    public function queueScraper()
    {
        RunJobScraperJob::dispatch();

        return redirect()
            ->route('jobs.index')
            ->with('status', 'Scraper job has been queued.');
    }

    /**
     * Export current filtered jobs as CSV.
     */
    public function exportCsv(JobFilterRequest $request): StreamedResponse
    {
        $fileName = 'jobs_export_' . now()->format('Ymd_His') . '.csv';

        $callback = function () use ($request) {
            $handle = fopen('php://output', 'w');

            // CSV header
            fputcsv($handle, [
                'Job Title',
                'Company',
                'Location',
                'Remote/On-site',
                'Permanent/Temporary',
                'Date Posted',
                'Source Website',
                'URL',
                'Date Scraped',
                'Description',
                'Duties',
                'Qualifications',
                'How to Apply',
                'Category',
            ]);

            $query = Job::query();

            if ($keyword = $request->input('keyword')) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', "%{$keyword}%")
                        ->orWhere('company', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%");
                });
            }

            if ($company = $request->input('company')) {
                $query->where('company', 'like', "%{$company}%");
            }

            if ($source = $request->input('source')) {
                $query->where('source', $source);
            }

            if ($category = $request->input('category')) {
                $query->where('category', $category);
            }

            if ($fromDate = $request->input('from_date')) {
                $query->whereDate('date_posted', '>=', $fromDate);
            }

            if ($toDate = $request->input('to_date')) {
                $query->whereDate('date_posted', '<=', $toDate);
            }

            $query->orderByDesc('date_posted')->chunk(200, function ($jobs) use ($handle) {
                foreach ($jobs as $job) {
                    fputcsv($handle, [
                        $job->title,
                        $job->company,
                        $job->location,
                        $job->is_remote === null ? '' : ($job->is_remote ? 'Remote' : 'On-site'),
                        $job->employment_type,
                        optional($job->date_posted)->toDateString(),
                        $job->source,
                        $job->url,
                        optional($job->date_scraped)->toDateTimeString(),
                        $job->description,
                        $job->duties,
                        $job->qualifications,
                        $job->how_to_apply,
                        $job->category,
                    ]);
                }
            });

            fclose($handle);
        };

        return response()->streamDownload($callback, $fileName, [
            'Content-Type' => 'text/csv',
        ]);
    }

    /**
     * API endpoint /api/jobs
     */
    public function apiIndex(Request $request)
    {
        $query = Job::query();

        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('company', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->input('category'));
        }

        $jobs = $query->orderByDesc('date_posted')
            ->orderByDesc('date_scraped')
            ->paginate(20);

        return response()->json($jobs);
    }
}
