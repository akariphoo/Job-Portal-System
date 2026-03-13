<!DOCTYPE html>
<html>
<head>
    <title>Applications Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h2>Applications Report</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Job</th>
                <th>Candidate</th>
                <th>Status</th>
                <th>Match Score</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($applications as $app)
                <tr>
                    <td>{{ $app->id }}</td>
                    <td>{{ $app->job->title ?? '' }}</td>
                    <td>{{ $app->user->name ?? '' }}</td>
                    <td>{{ ucfirst($app->status) }}</td>
                    <td>{{ $app->keyword_score ?? 0 }}%</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
