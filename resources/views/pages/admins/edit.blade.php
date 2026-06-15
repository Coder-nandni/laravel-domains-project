@extends('layouts.web')

@section('section')

<div class="card shadow-sm">
<div class="card-header bg-dark text-white">
    <h3>Assign Role</h3>
</div>

<div class="card-body">

<form action="{{ route('admins.update',$admin->id) }}" method="POST">
@csrf

<div class="mb-3">
    <label>Select Role</label>
    <select name="role" class="form-control">

        @foreach($roles as $role)
            <option value="{{ $role->name }}"
                {{ $admin->hasRole($role->name) ? 'selected' : '' }}>
                {{ $role->name }}
            </option>
        @endforeach

    </select>
</div>

<button class="btn btn-success">Update</button>

</form>

</div>
</div>

@endsection