<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\CategoryController;

Route::prefix('admin')->middleware(['auth','role:Admin'])->name('admin.')->group(function(){
    Route::resource('categories',CategoryController::class);
});
