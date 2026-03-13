<?php

use App\Http\Controllers\TotalCountController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'role:Admin,Recruiter,Employer'])->group(function () {
    // Route::get('/admin/dashboard', function () {
    //     return view('admin.total_count');
    // })->name('admin.dashboard');

    Route::get('/admin/dashboard', [TotalCountController::class, 'index'])->name('total_count');
});
