@extends('admin.dashboard')

@section('content')
<div class="p-6 bg-white rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Applications Report</h2>

    <div class="mb-4 flex gap-2">
        <a href="{{ route('admin.reports.export', ['type'=>'csv','report'=>'applications']) }}"
           class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Export CSV</a>
        <a href="{{ route('admin.reports.export', ['type'=>'pdf','report'=>'applications']) }}"
           class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Export PDF</a>
    </div>

    <table class="min-w-full border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">ID</th>
                <th class="p-2 border">Job</th>
                <th class="p-2 border">Candidate</th>
                <th class="p-2 border">Status</th>
                <th class="p-2 border">Keyword Score</th>
            </tr>
        </thead>
        <tbody>
            @foreach($applications as $app)
            <tr>
                <td class="p-2 border">{{ $app->id }}</td>
                <td class="p-2 border">{{ $app->job->title ?? '' }}</td>
                <td class="p-2 border">{{ $app->user->name ?? '' }}</td>
                <td class="p-2 border">{{ ucfirst($app->status) }}</td>
                <td class="p-2 border">{{ $app->keyword_score ?? 0 }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
