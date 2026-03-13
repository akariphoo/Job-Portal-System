<?php

use App\Http\Controllers\JobSeeker\ApplicationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:Job Seeker'])->prefix('jobseeker')->name('jobseeker.')->group(function () {
    // job lists
    Route::get('/jobs/lists', [ApplicationController::class, 'jobLists'])
        ->name('jobs.lists');

    // Apply Job
    Route::post('/jobs/{job}/apply', [ApplicationController::class, 'apply'])
        ->name('jobs.apply');

    // My Applications
    Route::get('/applications', [ApplicationController::class, 'myApplications'])
        ->name('jobs.myApplications.index');
});
