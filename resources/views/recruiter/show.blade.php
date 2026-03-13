@extends('admin.dashboard')

@section('content')
    <div class="p-6">

        <h1 class="text-2xl font-bold mb-6">Application Detail</h1>

        <div class="bg-white shadow rounded p-6">

            <p class="mb-3">
                <strong>Candidate:</strong>
                {{ $application->user->name }}
            </p>

            <p class="mb-3">
                <strong>Email:</strong>
                {{ $application->user->email }}
            </p>

            <p class="mb-3">
                <strong>Job Title:</strong>
                {{ $application->job->title }}
            </p>

            <p class="mb-3">
                <strong>Status:</strong>
                {{ ucfirst($application->status) }}
            </p>

            <p class="mb-3">

                <strong>CV:</strong>

                <a href="{{ asset('storage/' . $application->cv_path) }}" class="text-indigo-600" target="_blank">

                    Download CV

                </a>

            </p>

            @if ($application->status == 'applied')
                <div class="flex gap-3 mt-4">

                    <form method="POST" action="{{ route('recruiter.applications.shortlist', $application->id) }}">
                        @csrf
                        <button class="bg-green-500 text-white px-4 py-2 rounded">
                            Shortlist
                        </button>
                    </form>

                    <form method="POST" action="{{ route('recruiter.applications.reject', $application->id) }}">
                        @csrf
                        <button class="bg-red-500 text-white px-4 py-2 rounded">
                            Reject
                        </button>
                    </form>

                </div>
            @endif

        </div>

    </div>
@endsection
