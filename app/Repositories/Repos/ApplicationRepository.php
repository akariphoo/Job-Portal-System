<?php

namespace App\Repositories\Repos;

use App\Models\Application;
use App\Models\Job;
use App\Repositories\Interfaces\ApplicationRepositoryInterface;
use Smalot\PdfParser\Parser;

class ApplicationRepository implements ApplicationRepositoryInterface
{

    public function applyJob(array $data)
    {
        $job = Job::with('category')->findOrFail($data['job_id']);

        // Split title and category into keywords
        $keywords = preg_split(
            '/[\s,\/\-]+/',
            strtolower($job->title . ' ' . ($job->category->name ?? ''))
        );

        $keywords = array_unique(array_filter($keywords));

        // Read CV text
        $cvText = $this->extractPdfText($data['cv_path']);

        $matched = [];

        foreach ($keywords as $keyword) {

            if ($keyword && str_contains($cvText, $keyword)) {
                $matched[] = $keyword;
            }
        }

        $score = 0;

        if (count($keywords) > 0) {
            $score = round((count($matched) / count($keywords)) * 100);
        }

        $data['keyword_score'] = $score;
        $data['match_keyword'] = implode(',', $matched);

        return Application::create($data);
    }

    public function extractPdfText($filePath)
    {
        $parser = new Parser();
        $pdf = $parser->parseFile(storage_path('app/public/' . $filePath));
        $text = $pdf->getText();

        return strtolower($text); // make lowercase for keyword matching
    }

    public function getJobApplications($jobId)
    {
        return Application::with('user')
            ->where('job_id', $jobId)
            ->latest()
            ->paginate(10);
    }

    public function updateStatus($id, $status)
    {
        $application = Application::findOrFail($id);
        $application->update(['status' => $status]);

        return $application;
    }
}
