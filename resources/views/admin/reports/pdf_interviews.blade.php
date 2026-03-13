<!DOCTYPE html>
<html>
<head>
    <title>Interviews Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #f0f0f0; }
    </style>
</head>
<body>
    <h2>Interviews Report</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Job</th>
                <th>Candidate</th>
                <th>Date & Time</th>
                <th>Type</th>
                <th>Outcome</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($interviews as $interview)
                <tr>
                    <td>{{ $interview->id }}</td>
                    <td>{{ $interview->application->job->title ?? '' }}</td>
                    <td>{{ $interview->application->user->name ?? '' }}</td>
                    <td>{{ \Carbon\Carbon::parse($interview->interview_date)->format('d M Y H:i') }}</td>
                    <td>{{ ucfirst($interview->type) }}</td>
                    <td>{{ ucfirst($interview->outcome ?? 'Pending') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
