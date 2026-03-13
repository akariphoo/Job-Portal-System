<?php

namespace App\Repositories\Interfaces;

interface RecruiterRepositoryInterface
{
    public function getAllApplications();

    public function findById($id);

    public function shortlist($id);

    public function reject($id);

    public function countAll();

    public function countByStatus($status);

    public function scheduleInterview($id, array $data);

    public function updateInterviewOutcome($id, $outcome);
}
