<?php

namespace App\Jobs;

use App\Services\JobScraperService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class RunJobScraperJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 3600;

    public function handle(JobScraperService $scraperService): void
    {
        Log::info('RunJobScraperJob started.');

        try {
            $jobs = $scraperService->runScraper();
            $count = $scraperService->syncJobs($jobs);

            Log::info('RunJobScraperJob completed.', ['synced_jobs' => $count]);
        } catch (\Throwable $e) {
            Log::error('RunJobScraperJob failed.', ['exception' => $e]);
            $this->fail($e);
        }
    }
}
