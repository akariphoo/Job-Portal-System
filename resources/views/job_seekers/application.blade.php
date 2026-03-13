@extends('layouts.jobseeker')

@section('content')
<h2 class="text-xl font-bold mb-4">My Applications</h2>

<table class="w-full border border-gray-300">

    <tr class="bg-gray-100">
        <th class="p-2 border">Job</th>
        <th class="p-2 border">Application Status</th>
        <th class="p-2 border">Interview Status</th>
        <th class="p-2 border">Applied Date</th>
    </tr>

    @foreach ($applications as $app)
    <tr class="text-center">

        <td class="p-2 border">
            {{ $app->job->title }}
        </td>

        <td class="p-2 border">
            @if($app->status == 'applied')
                <span class="bg-blue-200 px-2 py-1 rounded">Applied</span>
            @elseif($app->status == 'shortlisted')
                <span class="bg-yellow-200 px-2 py-1 rounded">Shortlisted</span>
            @elseif($app->status == 'rejected')
                <span class="bg-red-200 px-2 py-1 rounded">Rejected</span>
            @elseif($app->status == 'hired')
                <span class="bg-green-200 px-2 py-1 rounded">Hired</span>
            @else
                {{ ucfirst($app->status) }}
            @endif
        </td>

        <td class="p-2 border">
            @if($app->interview)
                @if($app->interview->outcome)
                    <span class="bg-green-200 px-2 py-1 rounded">
                        {{ ucfirst($app->interview->outcome) }}
                    </span>
                @else
                    <span class="bg-yellow-200 px-2 py-1 rounded">
                        Interview Scheduled
                    </span>
                @endif
            @else
                <span class="text-gray-500">
                    Not Scheduled
                </span>
            @endif
        </td>

        <td class="p-2 border">
            {{ $app->created_at->format('d M Y') }}
        </td>

    </tr>
    @endforeach

</table>

<div class="mt-4">
    {{ $applications->links() }}
</div>

@endsection
