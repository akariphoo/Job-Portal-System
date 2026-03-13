@extends('layouts.jobseeker')

@section('content')
    <div class="p-6">

        <h2 class="text-2xl font-bold mb-6 text-gray-800">Available Jobs</h2>

        <!-- Search / Filter -->
        <form method="GET" action="" class="flex flex-wrap gap-4 mb-6">
            <input type="text" name="title" placeholder="Search by title" value="{{ request('title') }}"
                class="p-2 border rounded w-full md:w-1/3">
            <input type="text" name="location" placeholder="Location" value="{{ request('location') }}"
                class="p-2 border rounded w-full md:w-1/3">
            <select name="category_id" class="p-2 border rounded w-full md:w-1/3">
                <option value="">-- Category --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">Search</button>
        </form>

        <!-- Jobs List -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($jobs as $job)
                <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-6 flex flex-col justify-between">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-700 mb-2">{{ $job->title }}</h3>
                        <p class="text-gray-500 mb-1"><strong>Category:</strong> {{ $job->category->name ?? '-' }}</p>
                        <p class="text-gray-500 mb-1"><strong>Location:</strong> {{ $job->location ?? '-' }}</p>
                        <p class="text-gray-500 mb-1"><strong>Posted:</strong> {{ $job->created_at->format('d M Y') }}</p>
                    </div>

                    <!-- Apply Form -->
                    <form action="{{ route('jobseeker.jobs.apply', $job->id) }}" method="POST"
                        enctype="multipart/form-data" class="mt-4">
                        @csrf
                        <input type="file" name="cv" required class="w-full mb-2 p-2 border rounded">
                        <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                            Apply
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-6">
            {{ $jobs->appends(request()->query())->links() }}
        </div>
    </div>
@endsection
