@extends('admin.dashboard')

@section('content')
<div class="p-6 bg-white rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Interviews Report</h2>

    <div class="mb-4 flex gap-2">
        <a href="{{ route('admin.reports.export', ['type'=>'csv','report'=>'interviews']) }}"
           class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Export CSV</a>
        <a href="{{ route('admin.reports.export', ['type'=>'pdf','report'=>'interviews']) }}"
           class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Export PDF</a>
    </div>

    <table class="min-w-full border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">ID</th>
                <th class="p-2 border">Job</th>
                <th class="p-2 border">Candidate</th>
                <th class="p-2 border">Date</th>
                <th class="p-2 border">Type</th>
                <th class="p-2 border">Outcome</th>
            </tr>
        </thead>
        <tbody>
            @foreach($interviews as $interview)
            <tr>
                <td class="p-2 border">{{ $interview->id }}</td>
                <td class="p-2 border">{{ $interview->application->job->title ?? '' }}</td>
                <td class="p-2 border">{{ $interview->application->user->name ?? '' }}</td>
                <td class="p-2 border">{{ $interview->interview_date }}</td>
                <td class="p-2 border">{{ ucfirst($interview->type) }}</td>
                <td class="p-2 border">{{ ucfirst($interview->outcome ?? 'Pending') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
