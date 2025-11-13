@extends('layout')

@section('content')
<div class="container mt-5">
    <h2>Edit Feedback</h2>

    <form method="POST" action="{{ route('feedback.update', $feedback->id) }}">
        @csrf
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $feedback->name }}" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $feedback->email }}" required>
        </div>
        <div class="mb-3">
            <label>Message</label>
            <textarea name="message" class="form-control" required>{{ $feedback->message }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('feedback.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
