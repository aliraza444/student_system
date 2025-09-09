@extends('layouts.app')

@section('content')
<div class="status-container">
    <h1>Check Admission Status</h1>

    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    <form action="{{ route('status') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="email">Enter your registered email:</label>
            <input type="email" name="email" id="email" required>
            @error('email')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>
        <button type="submit" class="btn">Check Status</button>
    </form>
</div>
@endsection
