@extends('layout')

@section('content')
<div class="container mt-5">
    <h2>All Feedback</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered mt-3">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Message</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($feedbacks as $feedback)
                <tr>
                    <td>{{ $feedback->id }}</td>
                    <td>{{ $feedback->name }}</td>
                    <td>{{ $feedback->email }}</td>
                    <td>{{ $feedback->message }}</td>
                    <td>
                        <a href="{{ route('feedback.edit', $feedback->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <a href="{{ route('feedback.destroy', $feedback->id) }}" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Delete this feedback?')">Delete</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">No feedback yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
