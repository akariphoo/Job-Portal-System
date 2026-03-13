<?php

use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\CheckRoleMiddleware;
use App\Http\Middleware\EmployerMiddleware;
use App\Http\Middleware\JobSeekerMiddleware;
use App\Http\Middleware\RecruiterMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')
                ->group(__DIR__.'/../routes/admin.php');
            Route::middleware('web')
                ->group(__DIR__.'/../routes/user.php');
            Route::middleware('web')
                ->group(__DIR__.'/../routes/category.php');
            Route::middleware('web')
                ->group(__DIR__.'/../routes/job.php');
            Route::middleware('web')
                ->group(__DIR__.'/../routes/job_seeker.php');
            Route::middleware('web')
                ->group(__DIR__.'/../routes/recruiter.php');
            Route::middleware('web')
                ->group(__DIR__.'/../routes/report.php');
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
             'role' => CheckRoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
