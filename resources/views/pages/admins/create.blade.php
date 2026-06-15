@extends('layouts.web')

@section('section')

<div class="card">
    <div class="card-header">
        <h3>Add User</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control">
            </div>

            <div class="mb-3">
                <label>Role</label>
                <select name="role" class="form-control">
                    <option value="">Select Role</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}">{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>

            <button class="btn btn-success">Save User</button>
            <a href="{{ route('admins.index') }}"
           class="btn btn-secondary px-4 rounded-pill">
            ⬅ Back
        </a>
        </form>
    </div>
</div>

@endsection