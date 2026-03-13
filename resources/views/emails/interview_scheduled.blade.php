<!DOCTYPE html>
<html>
<head>
    <title>Interview Scheduled</title>
</head>
<body>
    <p>Hello {{ $application->user->name }},</p>

    <p>Your interview for <strong>{{ $application->job->title }}</strong> has been scheduled.</p>

    <p><strong>Date & Time:</strong> {{ $application->interview->interview_date }}</p>
    <p><strong>Type:</strong> {{ ucfirst($application->interview->type ?? '') }}</p>

    @if($application->interview->meeting_link)
        <p><strong>Online Meeting Link:</strong> <a href="{{ $application->interview->meeting_link }}">{{ $application->interview->meeting_link }}</a></p>
    @else
        <p>This is an offline interview.</p>
    @endif

    <p>Best of luck!</p>
</body>
</html>
