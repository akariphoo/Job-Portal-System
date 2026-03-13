@extends('admin.dashboard')

@section('content')
    <div class="p-6">

        <div class="flex justify-between mb-6">
            <h1 class="text-2xl font-bold">Job Applications</h1>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded overflow-x-auto">

            <table class="min-w-full">

                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 text-center">ID</th>
                        <th class="p-3 text-center">Candidate</th>
                        <th class="p-3 text-center">Job</th>
                        <th class="p-3 text-center">Status</th>
                        <th class="p-3 text-center">CV</th>
                        <th class="p-3 text-center">Match Score</th>
                        <th class="p-3 text-center">Interview</th>
                        <th class="p-3 text-center">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $no = 1;
                    @endphp

                    @foreach ($applications as $app)
                        <tr class="border-b">

                            <td class="p-3">{{ $no ++}}</td>

                            <td class="p-3">
                                {{ $app->user->name }}
                            </td>

                            <td class="p-3">
                                {{ $app->job->title }}
                            </td>

                            <td class="p-3">

                                <span
                                    class="px-2 py-1 rounded text-white text-sm

                                    @if ($app->status == 'applied') bg-yellow-500
                                    @elseif($app->status == 'shortlisted')
                                        bg-green-500
                                    @elseif($app->status == 'rejected')
                                        bg-red-500
                                    @elseif($app->status == 'interview')
                                        bg-blue-500 @endif

                                ">
                                    {{ ucfirst($app->status) }}
                                </span>

                            </td>

                            <td class="p-3">

                                <a href="{{ asset('storage/' . $app->cv_path) }}" class="text-indigo-600 underline"
                                    target="_blank">

                                    Download CV

                                </a>

                            </td>
                            <td class="p-3 text-center">

                                @if ($app->keyword_score)
                                    <span
                                        class="px-2 py-1 rounded text-white text-sm
                                        @if ($app->keyword_score >= 80) bg-green-500
                                        @elseif($app->keyword_score >= 50) bg-yellow-500
                                        @else bg-red-500 @endif
                                    ">
                                        {{ $app->keyword_score }}%
                                    </span>
                                    <div class="text-xs text-gray-600 mt-1">
                                        {{ $app->match_keyword }}
                                    </div>
                                @else
                                    <span class="text-gray-400">N/A</span>
                                @endif

                            </td>

                            <td class="p-3 text-sm">

                                @if (optional($app->interview)->interview_date)
                                    <div>
                                        {{ \Carbon\Carbon::parse($app->interview_date)->format('d M Y H:i') }}
                                    </div>

                                    <div class="text-gray-500">
                                        {{ ucfirst(optional($app->interview)->type) }}
                                    </div>
                                @else
                                    <span class="text-gray-400">Not scheduled</span>
                                @endif

                            </td>

                            <td class="p-3 flex flex-wrap gap-2">

                                {{-- Shortlist --}}
                                @if ($app->status == 'applied')
                                    <form method="POST"
                                        action="{{ route('recruiter.applications.shortlist', $app->id) }}">

                                        @csrf

                                        <button class="bg-green-500 text-white px-3 py-1 rounded">
                                            Shortlist
                                        </button>

                                    </form>

                                    {{-- Reject --}}
                                    <form method="POST" action="{{ route('recruiter.applications.reject', $app->id) }}">

                                        @csrf

                                        <button class="bg-red-500 text-white px-3 py-1 rounded">
                                            Reject
                                        </button>

                                    </form>
                                @endif


                                {{-- View --}}
                                <a href="{{ route('recruiter.applications.show', $app->id) }}"
                                    class="bg-gray-500 text-white px-3 py-1 rounded">

                                    View

                                </a>


                                {{-- Schedule Interview --}}
                                @if ($app->status == 'shortlisted')
                                    <button onclick="openInterviewModal({{ $app->id }})"
                                        class="bg-blue-500 text-white px-3 py-1 rounded">

                                        Schedule Interview

                                    </button>
                                @endif


                                {{-- Update Outcome --}}
                                @if ($app->status == 'interview_scheduled')
                                    <form method="POST"
                                        action="{{ route('recruiter.applications.updateOutcome', $app->id) }}">

                                        @csrf

                                        <select name="outcome" class="border rounded px-2 py-1">

                                            <option value="pass">Pass</option>
                                            <option value="fail">Fail</option>

                                        </select>

                                        <button class="bg-purple-500 text-white px-3 py-1 rounded">
                                            Update
                                        </button>

                                    </form>
                                @endif

                            </td>

                        </tr>
                    @endforeach

                </tbody>

            </table>

        </div>

        <div class="mt-4">
            {{ $applications->links() }}
        </div>

    </div>


    {{-- ================= Interview Modal ================= --}}

    {{-- ================= Interview Modal ================= --}}

    <div id="interviewModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">

        <div class="bg-white w-[500px] rounded-lg shadow-xl relative p-8">

            <h2 class="text-2xl font-bold mb-6">
                Schedule Interview
            </h2>

            <form method="POST" id="interviewForm">

                @csrf

                {{-- Interview Date --}}
                <div class="mb-5">

                    <label class="block mb-2 font-medium">
                        Interview Date & Time
                    </label>

                    <input type="datetime-local" name="interview_date" required
                        class="w-full border rounded p-3 focus:outline-none focus:ring-2 focus:ring-blue-400">

                </div>


                {{-- Interview Type --}}
                <div class="mb-5">

                    <label class="block mb-2 font-medium">
                        Interview Type
                    </label>

                    <select name="interview_type" class="w-full border rounded p-3 focus:ring-2 focus:ring-blue-400">

                        <option value="offline">Offline</option>
                        <option value="online">Online</option>

                    </select>

                </div>


                {{-- Meeting Link --}}
                <div class="mb-6">

                    <label class="block mb-2 font-medium">
                        Zoom / Google Meet Link
                    </label>

                    <textarea name="meeting_link" rows="3" placeholder="Paste Zoom or Google Meet link here"
                        class="w-full border rounded p-3 focus:ring-2 focus:ring-blue-400"></textarea>

                </div>


                {{-- Buttons --}}
                <div class="flex justify-end gap-3">

                    <button type="button" onclick="closeInterviewModal()"
                        class="bg-red-400 hover:bg-red-500 text-red px-4 py-2 rounded">

                        Cancel

                    </button>

                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded">

                        Schedule Interview

                    </button>

                </div>

            </form>

        </div>

    </div>


    {{-- ================= JS ================= --}}

    <script>
        function openInterviewModal(appId) {

            let modal = document.getElementById('interviewModal');
            let form = document.getElementById('interviewForm');

            form.action = "/recruiter/applications/" + appId + "/schedule-interview";

            modal.classList.remove('hidden');
            modal.classList.add('flex');

        }

        function closeInterviewModal() {
            let modal = document.getElementById('interviewModal');
            modal.classList.add('hidden');
        }
    </script>
@endsection
