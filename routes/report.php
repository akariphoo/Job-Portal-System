<?php

use Illuminate\Support\Facades\Route;

Route::prefix('admin')->middleware(['auth','role:Admin'])->name('admin.')->group(function(){

    // Reports main page
    Route::get('reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('reports.index');

    // Users report
    Route::get('reports/users', [App\Http\Controllers\Admin\ReportController::class, 'usersReport'])->name('reports.users');

    // Jobs report
    Route::get('reports/jobs', [App\Http\Controllers\Admin\ReportController::class, 'jobsReport'])->name('reports.jobs');

    // Applications report
    Route::get('reports/applications', [App\Http\Controllers\Admin\ReportController::class, 'applicationsReport'])->name('reports.applications');

    // Interviews report
    Route::get('reports/interviews', [App\Http\Controllers\Admin\ReportController::class, 'interviewsReport'])->name('reports.interviews');

    // Export as CSV/PDF
    Route::get('reports/export/{type}/{report}', [App\Http\Controllers\Admin\ReportController::class, 'export'])->name('reports.export');
});
