<?php

namespace App\Http\Controllers\JobSeeker;

use App\Http\Controllers\Controller;
use App\Mail\InterviewScheduled;
use App\Models\Application;
use App\Models\Category;
use App\Repositories\Interfaces\ApplicationRepositoryInterface;
use App\Repositories\Interfaces\JobRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ApplicationController extends Controller
{
    protected $applicationRepo;
    protected $jobRepo;

    public function __construct(ApplicationRepositoryInterface $applicationRepo, JobRepositoryInterface $jobRepo)
    {
        $this->applicationRepo = $applicationRepo;
        $this->jobRepo = $jobRepo;
    }

    public function jobLists(Request $request)
    {
        $filters = [
            'title' => $request->title,
            'location' => $request->location,
            'category_id' => $request->category_id,
        ];

        $jobs = $this->jobRepo->getAll($filters);
        $categories = Category::all();

        return view('job_seekers.job_lists', compact('jobs', 'categories', 'filters'));
    }

    public function apply(Request $request, $jobId)
    {
        $alreadyApplied = Application::where('job_id', $jobId)
            ->where('user_id', auth()->id())
            ->exists();

        if ($alreadyApplied) {
            return back()->with('error', 'You have already applied for this job.');
        }

        $request->validate([
            'cv' => 'required|mimes:pdf,doc,docx|max:2048'
        ]);

        $path = $request->file('cv')->store('cvs', 'public');

        $data = [
            'job_id' => $jobId,
            'user_id' => auth()->id(),
            'cv_path' => $path,
            'status' => 'applied'
        ];

        $this->applicationRepo->applyJob($data);

        return back()->with('success', 'Application submitted successfully');
    }

    public function myApplications()
    {
        $applications = Application::with('job')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('job_seekers.application', compact('applications'));
    }

    public function jobApplications($jobId)
    {
        $applications = $this->applicationRepo->getJobApplications($jobId);

        return view('recruiter.application_list', compact('applications'));
    }
}
