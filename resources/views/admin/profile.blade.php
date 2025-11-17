@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="row">
    <main class="col-md-10 ms-sm-auto main-main">
        <div class="container-fluid main-dash">
<div class="container mt-5">
    <h2>My Profile</h2>

    <div id="alert"></div>

    <form id="profileForm">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ $employee->name }}">
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ $employee->email }}">
        </div>

        <div class="mb-3">
            <label for="role" class="form-label">Role</label>
            <input type="role" id="role" name="role" class="form-control" value="{{ $employee->role->name }}" readonly>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">New Password (leave blank to keep current)</label>
            <input type="password" id="password" name="password" class="form-control">
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Confirm New Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update Profile</button>
    </form>
</div>

<script>
document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    fetch("{{ route('profile.update') }}", {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Accept': 'application/json'
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        let alertDiv = document.getElementById('alert');
        if(data.status === 'success') {
            alertDiv.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
        } else {
            alertDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
        }
    })
    .catch(err => {
        console.error(err);
        document.getElementById('alert').innerHTML = `<div class="alert alert-danger">Something went wrong.</div>`;
    });
});
</script>
@endsection
