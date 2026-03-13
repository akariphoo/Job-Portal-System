<?php

namespace App\Repositories\Interfaces;

interface ApplicationRepositoryInterface
{
    public function applyJob(array $data);
    public function getJobApplications($jobId);
    public function updateStatus($id, $status);
}
