<?php

use App\Http\Controllers\JobController;
use Illuminate\Support\Facades\Route;

// Home redirects to jobs dashboard
Route::get('/', function () {
    return redirect()->route('jobs.index');
});

Route::middleware(['web'])->group(function () {
    Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');

    Route::post('/jobs/scrape/run', [JobController::class, 'runScraperNow'])->name('jobs.scrape.run');
    Route::post('/jobs/scrape/queue', [JobController::class, 'queueScraper'])->name('jobs.scrape.queue');
    Route::get('/jobs/export/csv', [JobController::class, 'exportCsv'])->name('jobs.export.csv');
});
