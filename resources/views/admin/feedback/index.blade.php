@extends('layouts.app')

@section('content')
<div class="container">
    <h2>All User Feedbacks</h2>

    @if(session('success'))
        <div class="alert alert-success" style="color: green; font-weight: bold;">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User</th>
                <th>Subject</th>
                <th>Message</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($feedbacks as $fb)
            <tr>
                <td>{{ $fb->user->name }}</td>
                <td>{{ $fb->subject }}</td>
                <td>{{ $fb->message }}</td>
                <td>{{ $fb->status }}</td>
                <td>{{ $fb->created_at->format('d-m-Y') }}</td>
                <td>
                    <!-- <form action="{{ url('/admin/feedback/'.$fb->id) }}" method="POST"> -->
                        <form action="{{ route('admin.feedback.updateStatus', $fb->id) }}" method="POST">
                        @csrf
                        <select name="status" class="form-select d-inline-block w-auto">
                            <option value="New" {{ $fb->status == 'New' ? 'selected' : '' }}>New</option>
                            <option value="Reviewed" {{ $fb->status == 'Reviewed' ? 'selected' : '' }}>Reviewed</option>
                            <option value="Closed" {{ $fb->status == 'Closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                        <button class="btn btn-primary btn-sm">Update</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
