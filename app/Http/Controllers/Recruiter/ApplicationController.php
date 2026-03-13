<?php

namespace App\Http\Controllers\Recruiter;

use App\Http\Controllers\Controller;
use App\Mail\InterviewScheduled;
use App\Models\Application;
use App\Repositories\Interfaces\RecruiterRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ApplicationController extends Controller
{
    protected $applicationRepo;

    public function __construct(RecruiterRepositoryInterface $applicationRepo)
    {
        $this->applicationRepo = $applicationRepo;
    }

    public function applicationLists()
    {
        $applications = $this->applicationRepo->getAllApplications();

        return view('recruiter.application_list', compact('applications'));
    }

    public function index()
    {
        $totalApplications = $this->applicationRepo->countAll();

        $applied = $this->applicationRepo->countByStatus('applied');

        $shortlisted = $this->applicationRepo->countByStatus('shortlisted');

        $rejected = $this->applicationRepo->countByStatus('rejected');

        return view('recruiter.index', compact(
            'totalApplications',
            'applied',
            'shortlisted',
            'rejected'
        ));
    }

    public function show($id)
    {
        $application = $this->applicationRepo->findById($id);

        return view('recruiter.show', compact('application'));
    }

    public function shortlist($id)
    {
        $this->applicationRepo->shortlist($id);

        return back()->with('success', 'Applicant shortlisted.');
    }

    public function reject($id)
    {
        $this->applicationRepo->reject($id);

        return back()->with('success', 'Applicant rejected.');
    }


    public function scheduleInterview(Request $request, $id)
    {
        $request->validate([
            'interview_date' => 'required|date',
            'interview_type' => 'required|in:online,offline',
            'meeting_link' => 'nullable|url'
        ]);

        $this->applicationRepo->scheduleInterview($id, $request->only('interview_date', 'interview_type', 'meeting_link'));

        // Optional: send email notification
        $application = Application::findOrFail($id);
        Mail::to($application->user->email)->send(new InterviewScheduled($application));

        return back()->with('success', 'Interview scheduled.');
    }

    public function updateOutcome(Request $request, $id)
    {
        $request->validate([
            'outcome' => 'required|in:pass,fail'
        ]);

        $this->applicationRepo->updateInterviewOutcome($id, $request->outcome);

        return back()->with('success', 'Interview outcome updated.');
    }
}
