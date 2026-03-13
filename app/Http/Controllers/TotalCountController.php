<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Interview;
use App\Models\Job;
use App\Models\User;
use Illuminate\Http\Request;

class TotalCountController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $role = $user->role->name;

        // Users count by role (only for Admin)
        $usersCount = [];
        if ($role == 'Admin') {
            $usersCount = User::selectRaw('role_id, count(*) as total')
                ->groupBy('role_id')
                ->with('role')
                ->get()
                ->mapWithKeys(fn($u) => [$u->role->name => $u->total]);
        }

        // Jobs count by status
        $jobsCount = Job::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Applications count by status
        $applicationsCount = Application::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // CV Screening metrics (only for Recruiter)
        $cvMetrics = [];
        if ($role == 'Recruiter') {
            $cvMetrics = Job::withCount('applications')->get()->map(fn($job) => [
                'title' => $job->title,
                'applications' => $job->applications_count,
                'avg_match_score' => $job->applications()->avg('keyword_score') ?? 0,
            ]);
        }

        // Interview metrics
        $interviewsCount = Interview::selectRaw("type, count(*) as total")
            ->groupBy('type')
            ->pluck('total', 'type');

        // Recent activities (latest 5)
        $recentJobs = Job::latest()->take(5)->get();
        $recentApplications = Application::latest()->take(5)->get();
        $recentInterviews = Interview::latest()->take(5)->get();

        return view('admin.total_count', compact(
            'user',
            'role',
            'usersCount',
            'jobsCount',
            'applicationsCount',
            'cvMetrics',
            'interviewsCount',
            'recentJobs',
            'recentApplications',
            'recentInterviews'
        ));
    }
}
