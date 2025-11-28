<?php

namespace App\Services;

use App\Models\Job;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class JobScraperService
{
    public function runScraper(): array
    {
        // Use this or env('PYTHON_BINARY') if you prefer env
        $pythonPath = env('PYTHON_BINARY', 'C:\\Users\\user\\project-name\\venv\\Scripts\\python.exe');
        $scriptPath = base_path('scraper/scrape_jobs.py');

        if (! file_exists($scriptPath)) {
            throw new \RuntimeException("Scraper script not found at {$scriptPath}");
        }

        $command = escapeshellcmd("{$pythonPath} {$scriptPath} 2>&1");
        $output = shell_exec($command);

        if ($output === null) {
            throw new \RuntimeException('Scraper command failed or returned null.');
        }

        Log::debug('JobScraperService raw output', [
            'output_snippet' => substr($output, 0, 300),
        ]);

        // Decode full output; tolerate any odd UTF-8
        $data = json_decode($output, true, 512, JSON_INVALID_UTF8_SUBSTITUTE);

        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('Failed to decode scraper JSON.', [
                'error'          => json_last_error_msg(),
                'output_snippet' => substr($output, 0, 300),
            ]);
            throw new \RuntimeException('Failed to decode scraper JSON: ' . json_last_error_msg());
        }

        Log::debug('JobScraperService decoded count', ['count' => count($data)]);

        return $data;
    }

    public function syncJobs(array $jobs): int
    {
        Log::debug('syncJobs received count', ['count' => count($jobs)]);
        $count = 0;

        foreach ($jobs as $item) {
            Log::debug('syncJobs item', ['item' => $item]);
            try {
                $datePosted = isset($item['date_posted']) && $item['date_posted']
                    ? Carbon::parse($item['date_posted'])->toDateString()
                    : null;

                $dateScraped = isset($item['date_scraped']) && $item['date_scraped']
                    ? Carbon::parse($item['date_scraped'])
                    : now();

                $category = $this->detectCategory($item);

                Job::updateOrCreate(
                    [
                        'title'   => $item['title'] ?? '',
                        'company' => $item['company'] ?? null,
                        'source'  => $item['source'] ?? null,
                        'url'     => $item['url'] ?? null,
                    ],
                    [
                        'location'        => $item['location'] ?? null,
                        'is_remote'       => $item['is_remote'] ?? null,
                        'employment_type' => $item['employment_type'] ?? null,
                        'date_posted'     => $datePosted,
                        'description'     => $item['description'] ?? null,
                        'duties'          => $item['duties'] ?? null,
                        'qualifications'  => $item['qualifications'] ?? null,
                        'how_to_apply'    => $item['how_to_apply'] ?? null,
                        'date_scraped'    => $dateScraped,
                        'category'        => $category,
                    ]
                );

                $count++;
            } catch (\Throwable $e) {
                Log::error('Failed to sync job item', [
                    'exception' => $e,
                    'item'      => $item,
                ]);
            }
        }

        Log::debug('syncJobs completed', ['synced' => $count]);

        return $count;
    }

    protected function detectCategory(array $item): ?string
    {
        $text = strtolower(
            implode(' ', [
                $item['title'] ?? '',
                $item['description'] ?? '',
                $item['duties'] ?? '',
            ])
        );

        if (str_contains($text, 'developer') || str_contains($text, 'software') || str_contains($text, 'it')) {
            return 'IT';
        }

        if (str_contains($text, 'accountant') || str_contains($text, 'finance') || str_contains($text, 'accounting')) {
            return 'Finance';
        }

        if (str_contains($text, 'admin') || str_contains($text, 'administration') || str_contains($text, 'secretary')) {
            return 'Admin';
        }

        if (str_contains($text, 'engineer') || str_contains($text, 'engineering') || str_contains($text, 'civil')) {
            return 'Engineering';
        }

        return null;
    }
}
