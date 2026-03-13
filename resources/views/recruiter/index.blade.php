@extends('admin.dashboard')

@section('content')
<div class="p-6 space-y-6">

    {{-- Header --}}
    <div class="flex justify-between items-center">
        <h1 class="text-2xl font-bold text-gray-700">
            Recruiter Dashboard
        </h1>

        <a href="{{ route('recruiter.applications.lists') }}"
           class="bg-indigo-600 text-white px-5 py-2 rounded-lg shadow hover:bg-indigo-700 transition">
            View Applications
        </a>
    </div>


    {{-- Statistics --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        {{-- Total Applications --}}
        <div class="bg-white border-l-4 border-green-500 p-6 rounded-xl shadow hover:shadow-lg transition">
            <div class="flex justify-between items-center">
                <div>
                    <p class="text-sm opacity-80">Total Applications</p>
                    <h2 class="text-3xl font-bold mt-2">{{ $totalApplications }}</h2>
                </div>
                <div class="text-4xl opacity-70">
                    📄
                </div>
            </div>
        </div>


        {{-- Applied --}}
        <div class="bg-white border-l-4 border-green-500 p-6 rounded-xl shadow hover:shadow-lg transition">
            <p class="text-gray-500 text-sm">Applied</p>
            <h2 class="text-3xl font-bold text-gray-700 mt-2">
                {{ $applied }}
            </h2>
        </div>


        {{-- Shortlisted --}}
        <div class="bg-white border-l-4 border-green-500 p-6 rounded-xl shadow hover:shadow-lg transition">
            <p class="text-gray-500 text-sm">Shortlisted</p>
            <h2 class="text-3xl font-bold text-gray-700 mt-2">
                {{ $shortlisted }}
            </h2>
        </div>


        {{-- Rejected --}}
        <div class="bg-white border-l-4 border-green-500 p-6 rounded-xl shadow hover:shadow-lg transition">
            <p class="text-gray-500 text-sm">Rejected</p>
            <h2 class="text-3xl font-bold text-gray-700 mt-2">
                {{ $rejected }}
            </h2>
        </div>

    </div>

</div>
@endsection
