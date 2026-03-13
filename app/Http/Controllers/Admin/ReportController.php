<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Repositories\Interfaces\ReportRepositoryInterface;
use Illuminate\Http\Request;
use PDF;

class ReportController extends Controller
{
    protected $reportRepo;

    public function __construct(ReportRepositoryInterface $reportRepo)
    {
        $this->reportRepo = $reportRepo;
    }

    public function index()
    {
        return view('admin.reports.index');
    }

    public function usersReport()
    {
        $users = $this->reportRepo->getUsersReport();
        return view('admin.reports.users', compact('users'));
    }

    public function jobsReport()
    {
        $jobs = $this->reportRepo->getJobsReport();
        return view('admin.reports.jobs', compact('jobs'));
    }

    public function applicationsReport()
    {
        $applications = $this->reportRepo->getApplicationsReport();
        return view('admin.reports.applications', compact('applications'));
    }

    public function interviewsReport()
    {
        $interviews = $this->reportRepo->getInterviewsReport();
        return view('admin.reports.interviews', compact('interviews'));
    }

    public function export($type, $report)
    {
        // Get data
        switch ($report) {
            case 'users':
                $data = $this->reportRepo->getUsersReport();
                $viewData = ['users' => $data];
                $headers = ['ID', 'Name', 'Email', 'Role'];
                break;
            case 'jobs':
                $data = $this->reportRepo->getJobsReport();
                $viewData = ['jobs' => $data];
                $headers = ['ID', 'Title', 'Category', 'Employer', 'Status'];
                break;
            case 'applications':
                $data = $this->reportRepo->getApplicationsReport();
                $viewData = ['applications' => $data];
                $headers = ['ID', 'Job', 'Candidate', 'Status', 'Match Score'];
                break;
            case 'interviews':
                $data = $this->reportRepo->getInterviewsReport();
                $viewData = ['interviews' => $data];
                $headers = ['ID', 'Job', 'Candidate', 'Date', 'Type', 'Outcome'];
                break;
            default:
                abort(404);
        }

        // CSV Export
        if ($type == 'csv') {
            $filename = $report . '_report_' . date('Ymd_His') . '.csv';
            $filePath = storage_path('app/' . $filename);
            $handle = fopen($filePath, 'w');

            // Write header row
            fputcsv($handle, $headers);

            // Write data rows
            foreach ($data as $row) {
                switch ($report) {
                    case 'users':
                        fputcsv($handle, [$row->id, $row->name, $row->email, $row->role->name ?? ''], ',', '"');
                        break;
                    case 'jobs':
                        fputcsv($handle, [$row->id, $row->title, $row->category->name ?? '', $row->employer->name ?? '', $row->status]);
                        break;
                    case 'applications':
                        fputcsv($handle, [$row->id, $row->job->title ?? '', $row->user->name ?? '', $row->status, $row->keyword_score ?? 0]);
                        break;
                    case 'interviews':
                        fputcsv($handle, [$row->id, $row->application->job->title ?? '', $row->application->user->name ?? '', $row->interview_date, $row->type, $row->outcome]);
                        break;
                }
            }

            fclose($handle);
            return response()->download($filePath)->deleteFileAfterSend(true);
        }

        // PDF Export
        if ($type == 'pdf') {
            return PDF::loadView('admin.reports.pdf_' . $report, $viewData)
                ->download($report . '_report_' . date('Ymd_His') . '.pdf');
        }

        abort(404);
    }
}
