@extends('admin.dashboard')

@section('content')

<div class="p-6 space-y-6">

    {{-- Page Title --}}
    <div>
        <h2 class="text-2xl font-bold text-gray-700">
            Reports Dashboard
        </h2>
        <p class="text-gray-500 text-sm">
            View system reports and analytics
        </p>
    </div>


    {{-- Report Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        {{-- Users Report --}}
        <a href="{{ route('admin.reports.users') }}"
           class="bg-white p-6 rounded-xl shadow hover:shadow-xl transition border-l-4 border-indigo-500">

            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-700">
                        Users Report
                    </h3>
                    <p class="text-sm text-gray-500">
                        View all registered users
                    </p>
                </div>

                <div class="text-3xl">
                    👤
                </div>
            </div>

        </a>


        {{-- Jobs Report --}}
        <a href="{{ route('admin.reports.jobs') }}"
           class="bg-white p-6 rounded-xl shadow hover:shadow-xl transition border-l-4 border-blue-500">

            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-700">
                        Jobs Report
                    </h3>
                    <p class="text-sm text-gray-500">
                        Job listings statistics
                    </p>
                </div>

                <div class="text-3xl">
                    💼
                </div>
            </div>

        </a>


        {{-- Applications Report --}}
        <a href="{{ route('admin.reports.applications') }}"
           class="bg-white p-6 rounded-xl shadow hover:shadow-xl transition border-l-4 border-green-500">

            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-700">
                        Applications Report
                    </h3>
                    <p class="text-sm text-gray-500">
                        Job application insights
                    </p>
                </div>

                <div class="text-3xl">
                    📄
                </div>
            </div>

        </a>


        {{-- Interviews Report --}}
        <a href="{{ route('admin.reports.interviews') }}"
           class="bg-white p-6 rounded-xl shadow hover:shadow-xl transition border-l-4 border-purple-500">

            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-700">
                        Interviews Report
                    </h3>
                    <p class="text-sm text-gray-500">
                        Interview performance
                    </p>
                </div>

                <div class="text-3xl">
                    🎤
                </div>
            </div>

        </a>

    </div>

</div>

@endsection
