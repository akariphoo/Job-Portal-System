<?php

namespace App\Repositories\Repos;

use App\Models\Application;
use App\Models\Interview;
use App\Repositories\Interfaces\RecruiterRepositoryInterface;

class RecruiterRepository implements RecruiterRepositoryInterface
{
    public function getAllApplications()
    {
        return Application::with(['job', 'user'])
            ->latest()
            ->paginate(10);
    }

    public function findById($id)
    {
        return Application::findOrFail($id);
    }

    public function shortlist($id)
    {
        $application = $this->findById($id);

        $application->update([
            'status' => 'shortlisted'
        ]);

        return $application;
    }

    public function reject($id)
    {
        $application = $this->findById($id);

        $application->update([
            'status' => 'rejected'
        ]);

        return $application;
    }

    public function countAll()
    {
        return Application::count();
    }

    public function countByStatus($status)
    {
        return Application::where('status', $status)->count();
    }

    public function scheduleInterview($id, array $data)
    {
        $application = Application::findOrFail($id);

        // create interview record
        $interview = Interview::create([
            'application_id' => $application->id,
            'interview_date' => $data['interview_date'],
            'type' => $data['interview_type'] ?? 'offline',
            'meeting_link' => $data['meeting_link'] ?? null,
            'result' => 'pending'
        ]);

        // update application status
        $application->status = 'interview';
        $application->save();

        return $interview;
    }

    public function updateInterviewOutcome($id, $outcome)
    {
        $application = Application::findOrFail($id);
        $application->interview_outcome = $outcome; // pass/fail
        $application->save();

        return $application;
    }
}
