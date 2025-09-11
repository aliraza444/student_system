@extends('layouts.app')

@section('content')
<div class="status-container">
    <h1>Check Admission Status</h1>

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

   <p>Please <a href="{{ route('login') }}">login</a> to view your application status.</p>
</div>
@endsection
