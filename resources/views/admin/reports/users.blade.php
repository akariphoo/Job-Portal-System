@extends('admin.dashboard')

@section('content')
<div class="p-6 bg-white rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Users Report</h2>

    <div class="mb-4 flex gap-2">
        <a href="{{ route('admin.reports.export', ['type'=>'csv','report'=>'users']) }}"
           class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Export CSV</a>
        <a href="{{ route('admin.reports.export', ['type'=>'pdf','report'=>'users']) }}"
           class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Export PDF</a>
    </div>

    <table class="min-w-full border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">ID</th>
                <th class="p-2 border">Name</th>
                <th class="p-2 border">Email</th>
                <th class="p-2 border">Role</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td class="p-2 border">{{ $user->id }}</td>
                <td class="p-2 border">{{ $user->name }}</td>
                <td class="p-2 border">{{ $user->email }}</td>
                <td class="p-2 border">{{ $user->role->name }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
