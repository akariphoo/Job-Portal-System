<?php

use App\Http\Controllers\Recruiter\ApplicationController;
use Illuminate\Support\Facades\Route;

Route::prefix('recruiter')->middleware(['auth','role:Admin,Recruiter'])->group(function () {

    Route::get('/applications', [ApplicationController::class, 'index'])
        ->name('recruiter.applications.index');

    Route::get('/application-lists', [ApplicationController::class, 'applicationLists'])
        ->name('recruiter.applications.lists');

    Route::get('/applications/{id}', [ApplicationController::class, 'show'])
        ->name('recruiter.applications.show');

    Route::post('/applications/{id}/shortlist', [ApplicationController::class, 'shortlist'])
        ->name('recruiter.applications.shortlist');

    Route::post('/applications/{id}/reject', [ApplicationController::class, 'reject'])
        ->name('recruiter.applications.reject');

    // Schedule interview
    Route::post('/applications/{id}/schedule-interview', [ApplicationController::class, 'scheduleInterview'])
        ->name('recruiter.applications.scheduleInterview');

    // Update interview outcome
    Route::post('/applications/{id}/update-outcome', [ApplicationController::class, 'updateOutcome'])
        ->name('recruiter.applications.updateOutcome');
});
