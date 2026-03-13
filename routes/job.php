<?php

use App\Http\Controllers\Admin\JobController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->middleware(['auth','role:Admin,Employer'])->name('admin.')->group(function(){
    Route::resource('jobs',JobController::class);
    Route::get('jobs/{job}/approve',[JobController::class,'approve'])->name('jobs.approve');
    Route::get('jobs/{job}/reject',[JobController::class,'reject'])->name('jobs.reject');
});
