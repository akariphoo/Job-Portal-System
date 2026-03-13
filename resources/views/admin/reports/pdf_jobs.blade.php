<!DOCTYPE html>
<html>
<head>
    <title>Jobs Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h2>Jobs Report</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Category</th>
                <th>Employer</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($jobs as $job)
                <tr>
                    <td>{{ $job->id }}</td>
                    <td>{{ $job->title }}</td>
                    <td>{{ $job->category->name ?? '' }}</td>
                    <td>{{ $job->employer->name ?? '' }}</td>
                    <td>{{ ucfirst($job->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
