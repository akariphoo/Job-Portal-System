@extends('layouts.jobseeker')

@section('content')

<h2>Apply Job</h2>

<form action="{{ route('jobseeker.jobs.apply',$job->id) }}" method="POST" enctype="multipart/form-data">

@csrf

<input type="file" name="cv" required>

<button type="submit">
Apply Job
</button>

</form>

@endsection
