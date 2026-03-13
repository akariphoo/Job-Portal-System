<?php

namespace App\Repositories\Repos;

use App\Models\User;
use App\Models\Job;
use App\Models\Application;
use App\Models\Interview;
use App\Repositories\Interfaces\ReportRepositoryInterface;

class ReportRepository implements ReportRepositoryInterface
{
    public function getUsersReport()
    {
        return User::with('role')->get();
    }

    public function getJobsReport()
    {
        return Job::with('category','employer')->get();
    }

    public function getApplicationsReport()
    {
        return Application::with('job','user')->get();
    }

    public function getInterviewsReport()
    {
        return Interview::with('application.user','application.job')->get();
    }
}
