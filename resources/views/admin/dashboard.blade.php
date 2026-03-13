<x-app-layout>
    @php
        $user = Auth::user();
    @endphp

    <div class="flex h-screen bg-gray-100">

        <!-- Sidebar -->
        <aside class="w-64 bg-indigo-700 text-white flex-shrink-0">
            <div class="p-6 text-center border-b border-indigo-600">
                <h2 class="text-2xl font-bold">
                    @if ($user->role->name == 'Admin')
                        Admin Panel
                    @elseif($user->role->name == 'Recruiter')
                        Recruiter Panel
                    @elseif($user->role->name == 'Employer')
                        Employer Panel
                    @else
                        Job Seeker Panel
                    @endif
                </h2>
            </div>

            <nav class="mt-6">
                <ul>

                    {{-- Admin Links --}}
                    @if ($user->role->name == 'Admin')
                        <li class="px-6 py-3 hover:bg-indigo-600">
                            <a href="{{ route('total_count') }}" class="flex items-center gap-2">Dashboard</a>
                        </li>
                        <li class="px-6 py-3 hover:bg-indigo-600">
                            <a href="{{ route('admin.users.index') }}" class="flex items-center gap-2">Users</a>
                        </li>
                        <li class="px-6 py-3 hover:bg-indigo-600">
                            <a href="{{ route('admin.categories.index') }}"
                                class="flex items-center gap-2">Categories</a>
                        </li>
                    @endif
                    @if ($user->role->name == 'Admin' || $user->role->name == 'Employer')
                        <li class="px-6 py-3 hover:bg-indigo-600">
                            <a href="{{ route('admin.jobs.index') }}" class="flex items-center gap-2">Jobs</a>
                        </li>
                    @endif

                    @if ($user->role->name == 'Admin')
                        <li class="px-6 py-3 hover:bg-indigo-600">
                            <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-2">Reports
                        </li>
                    @endif

                    {{-- Recruiter / HR Links --}}
                    @if ($user->role->name == 'Recruiter')
                        <li class="px-6 py-3 hover:bg-indigo-600">
                            <a href="{{ route('recruiter.applications.index') }}" class="flex items-center gap-2">CV &
                                Applications</a>
                        </li>
                    @endif

                    {{-- Job Seeker Links --}}
                    @if ($user->role->name == 'Job Seeker')
                        <li class="px-6 py-3 hover:bg-indigo-600">
                            <a href="{{ route('jobseeker.jobs.lists') }}" class="flex items-center gap-2">Job
                                Listings</a>
                        </li>
                        <li class="px-6 py-3 hover:bg-indigo-600">
                            <a href="{{ route('jobseeker.applications.index') }}" class="flex items-center gap-2">My
                                Applications</a>
                        </li>
                    @endif

                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-8 overflow-auto">
            <div class="bg-white shadow px-6 py-4 flex justify-between items-center">
                <h1 class="text-xl font-semibold text-gray-700">
                    @if ($user->role->name == 'Admin')
                        Admin Dashboard
                    @elseif($user->role->name == 'Recruiter')
                        Recruiter Dashboard
                    @elseif($user->role->name == 'Employer')
                        Employer Dashboard
                    @else
                        Job Seeker Dashboard
                    @endif
                </h1>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition">
                        Logout
                    </button>
                </form>
            </div>

            <div class="mt-6">
                @yield('content')
            </div>
        </main>
    </div>
</x-app-layout>
