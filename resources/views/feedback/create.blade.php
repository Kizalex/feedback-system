@extends('layout')

@section('content')
<div class="container mt-5">
    <h2>Submit Your Feedback</h2>

    <form method="POST" action="{{ route('feedback.store') }}">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Full Name:</label>
            <input type="text" name="name" id="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email Address:</label>
            <input type="email" name="email" id="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="message" class="form-label">Your Message:</label>
            <textarea name="message" id="message" rows="4" class="form-control" required></textarea>
        </div>

        <button type="submit" class="btn btn-success">Send Feedback</button>
    </form>
</div>
@endsection
