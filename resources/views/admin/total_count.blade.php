@extends('admin.dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        {{-- Admin: Users Count --}}
        @if ($role == 'Admin')
            @foreach ($usersCount as $roleName => $count)
                <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition">
                    <h2 class="text-xl font-semibold text-gray-700">Total {{ $roleName }}</h2>
                    <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $count }}</p>
                </div>
            @endforeach
        @endif

        {{-- Jobs Count --}}
        @foreach (['active', 'expired', 'closed'] as $status)
            <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition">
                <h2 class="text-xl font-semibold text-gray-700">{{ ucfirst($status) }} Jobs</h2>
                <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $jobsCount[$status] ?? 0 }}</p>
            </div>
        @endforeach

        {{-- Applications Count --}}
        @foreach (['applied', 'shortlisted', 'rejected'] as $status)
            <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition">
                <h2 class="text-xl font-semibold text-gray-700">{{ ucfirst($status) }} Applications</h2>
                <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $applicationsCount[$status] ?? 0 }}</p>
            </div>
        @endforeach

        {{-- CV Screening Metrics for Recruiter --}}
        @if ($role == 'Recruiter')
            @foreach ($cvMetrics as $metric)
                <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition">
                    <h2 class="text-lg font-semibold text-gray-700">{{ $metric['title'] }}</h2>
                    <p>CVs: {{ $metric['applications'] }}</p>
                    <p>Avg Match Score: {{ round($metric['avg_match_score'], 2) }}%</p>
                </div>
            @endforeach
        @endif

        {{-- Interview Metrics --}}
        @foreach (['scheduled', 'completed', 'pending', 'passed', 'failed'] as $status)
            <div class="p-6 bg-white rounded-xl shadow hover:shadow-lg transition">
                <h2 class="text-xl font-semibold text-gray-700">{{ ucfirst($status) }} Interviews</h2>
                <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $interviewsCount[$status] ?? 0 }}</p>
            </div>
        @endforeach
    </div>

    {{-- Recent Activities --}}
    <div class="mt-8">
        <h2 class="text-2xl font-semibold text-gray-700 mb-4">Recent Activities</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <h3 class="font-semibold">New Jobs</h3>
                <ul class="list-disc list-inside">
                    @foreach ($recentJobs as $job)
                        <li>{{ $job->title }} ({{ $job->status }})</li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="font-semibold">New Applications</h3>
                <ul class="list-disc list-inside">
                    @foreach ($recentApplications as $app)
                        <li>{{ $app->user->name }} applied for {{ $app->job->title }}</li>
                    @endforeach
                </ul>
            </div>

            <div>
                <h3 class="font-semibold">Interviews</h3>
                <ul class="list-disc list-inside">
                    @foreach ($recentInterviews as $interview)
                        <li>{{ $interview->application->user->name }} - {{ $interview->type }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endsection
