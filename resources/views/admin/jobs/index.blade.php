@extends('admin.dashboard')

@section('title', 'Jobs')

@section('content')
<div class="p-6">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Job Management</h1>
        <a href="{{ route('admin.jobs.create') }}"
           class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
           Create Job
        </a>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <!-- Search / Filter -->
    <form method="GET" action="{{ route('admin.jobs.index') }}" class="mb-6 flex flex-wrap gap-3 items-center">
        <input type="text" name="title" placeholder="Search by Title"
               value="{{ $filters['title'] ?? '' }}"
               class="border-gray-300 rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
        <input type="text" name="location" placeholder="Location"
               value="{{ $filters['location'] ?? '' }}"
               class="border-gray-300 rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
        <select name="category_id" class="border-gray-300 rounded-lg px-4 py-2 focus:ring-indigo-500 focus:border-indigo-500">
            <option value="">-- Category --</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ (isset($filters['category_id']) && $filters['category_id']==$category->id)?'selected':'' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">
            Search
        </button>
        <a href="{{ route('admin.jobs.index') }}" class="px-4 py-2 bg-gray-200 rounded-lg hover:bg-gray-300 transition">
            Reset
        </a>
    </form>

    <!-- Jobs Table -->
    <div class="overflow-x-auto bg-white shadow rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-gray-700 font-medium">ID</th>
                    <th class="px-6 py-3 text-left text-gray-700 font-medium">Title</th>
                    <th class="px-6 py-3 text-left text-gray-700 font-medium">Category</th>
                    <th class="px-6 py-3 text-left text-gray-700 font-medium">Location</th>
                    <th class="px-6 py-3 text-left text-gray-700 font-medium">Employer</th>
                    <th class="px-6 py-3 text-left text-gray-700 font-medium">Status</th>
                    <th class="px-6 py-3 text-left text-gray-700 font-medium">Expiry Date</th>
                    <th class="px-6 py-3 text-left text-gray-700 font-medium">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @php
                    $no = 1;
                @endphp
                @foreach($jobs as $job)
                <tr>
                    <td class="px-6 py-4">{{ $no ++ }}</td>
                    <td class="px-6 py-4">{{ $job->title }}</td>
                    <td class="px-6 py-4">{{ $job->category->name ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $job->location ?? '-' }}</td>
                    <td class="px-6 py-4">{{ $job->employer->name ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-white text-sm
                            {{ $job->status=='active' ? 'bg-green-500' : ($job->status=='expired' ? 'bg-gray-500' : 'bg-red-500') }}">
                            {{ ucfirst($job->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4">{{ $job->expires_at ?? '-' }}</td>
                    <td class="px-6 py-4 flex flex-wrap gap-2">
                        <a href="{{ route('admin.jobs.edit', $job->id) }}"
                           class="px-3 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition">
                           Edit
                        </a>
                        <form action="{{ route('admin.jobs.destroy', $job->id) }}" method="POST"
                              onsubmit="return confirm('Delete this job?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition">
                                Delete
                            </button>
                        </form>
                        @if($job->status=='pending')
                        <a href="{{ route('admin.jobs.approve', $job->id) }}"
                           onclick="return confirm('Approve this job?')"
                           class="px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600 transition">
                           Approve
                        </a>
                        <a href="{{ route('admin.jobs.reject', $job->id) }}"
                           onclick="return confirm('Reject this job?')"
                           class="px-3 py-1 bg-gray-500 text-white rounded hover:bg-gray-600 transition">
                           Reject
                        </a>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $jobs->appends(request()->query())->links() }}
    </div>

</div>
@endsection
