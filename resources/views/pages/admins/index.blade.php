@extends('layouts.web')

@section('section')

<div class="card shadow-sm">
<div class="card-header bg-dark text-white d-flex justify-content-between">
     <h3 class="mb-0">👤 Admin List</h3>

    <a href="{{ route('users.create') }}" class="btn btn-success btn-sm">
    +Add User
    </a>
</div>

<div class="card-body">

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered text-center">

<thead class="table-dark">
<tr>
    <th>Sr.No</th>
    <th>Username</th>
    <th>Email</th>
    <th>Role</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

@foreach($admins as $key => $admin)
<tr>
<td>{{ $key+1 }}</td>
<td>{{ $admin->username }}</td>
<td>{{ $admin->email }}</td>

<td>
    @foreach($admin->getRoleNames() as $role)
        <span class="badge bg-info">{{ $role }}</span>
    @endforeach
</td>


<td>
    <a href="{{ route('admins.edit',$admin->id) }}" class="btn btn-warning btn-sm">
        Assign Role
    </a>
    
</td>
</tr>
@endforeach

</tbody>
</table>

</div>
</div>

@endsection