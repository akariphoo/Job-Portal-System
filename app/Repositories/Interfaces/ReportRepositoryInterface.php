<?php

namespace App\Repositories\Interfaces;

interface ReportRepositoryInterface
{
    public function getUsersReport();
    public function getJobsReport();
    public function getApplicationsReport();
    public function getInterviewsReport();
}
