@extends('layouts.app')

@section('content')
<div class="status-result">
    <h1>Admission Status</h1>

    <p><strong>Name:</strong> {{ $student->name }}</p>
    <p><strong>Email:</strong> {{ $student->email }}</p>
    <p><strong>Phone:</strong> {{ $student->phone }}</p>
    <p><strong>Previous Degree:</strong> {{ $student->previous_degree }}</p>

    <p><strong>Admission Status:</strong>
        @if($student->status === 'pending')
            <span style="color: orange; font-weight: bold;">⏳ Your admission is pending review.</span>
        @elseif($student->status === 'approved')
            <span style="color: green; font-weight: bold;">✅ Your admission has been approved!</span>
        @elseif($student->status === 'rejected')
            <span style="color: red; font-weight: bold;">❌ Your admission has been rejected.</span>
        @else
            <span style="color: gray; font-weight: bold;">Status not available.</span>
        @endif
    </p>

    <a href="{{ route('status.check') }}" class="btn btn-primary">Go to Home</a>
</div>
@endsection
