<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <title>Job Portal</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100">

    <!-- Navbar -->
    <nav class="bg-blue-600 text-white p-4">

        <div class="max-w-7xl mx-auto flex justify-between">

            <div class="font-bold text-lg">
                Job Portal
            </div>

            <div class="space-x-4">

                <a href="{{ route('jobseeker.jobs.lists') }}">Jobs</a>

                <a href="{{ route('jobseeker.jobs.myApplications.index') }}">My Applications</a>

                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button>Logout</button>
                </form>

            </div>

        </div>

    </nav>


    <!-- Page Content -->
    <div class="max-w-7xl mx-auto p-6">

        @if (session('success'))
            <div class="bg-green-200 text-green-800 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-200 text-red-800 p-3 rounded mb-4">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

    </div>

</body>

</html>
