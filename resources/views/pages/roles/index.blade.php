@extends('layouts.web')

@section('section')

<section class="content">
<div class="container-fluid">

<div class="card shadow-sm">

<div class="card-header bg-dark text-white d-flex justify-content-between">
    <h3 class="mb-0">🔐 Roles</h3>

    <a href="{{ route('roles.create') }}" class="btn btn-info btn-sm">
        + Add Role
    </a>
</div>

<div class="card-body">

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered text-center align-middle">

<thead class="table-dark">
<tr>
    <th width="5%;">Sr.No</th>
    <th width="20%;">Role Name</th>
    <th width="55%;">Permissions</th>
    <th width="20%">Action</th>
</tr>
</thead>

<tbody>
@foreach($roles as $key => $role)
<tr>
    <td>{{ $key + 1 }}</td>

    <td>
        <span class="badge bg-primary">{{ $role->name }}</span>
    </td>

    <!-- ✅ NEW COLUMN -->
    <td>
    @forelse($role->permissions as $permission)
        <span class="badge bg-light text-dark brder">
    
                <i class="bi bi-check-circle-fill"></i></i>
            {{ $permission->name }}
        </span>
    @empty
        <span class="text-danger">No Permissions</span>
    @endforelse
</td>

    <!-- ACTION -->
    <td>
        <a href="{{ route('roles.permissions', $role->id) }}" 
           class="btn btn-info btn-sm">
            Permissions
        </a>

        <form action="{{ route('roles.destroy', $role->id) }}" 
              method="POST" 
              style="display:inline-block">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">
                <i class="bi bi-trash"></i>
            </button>
        </form>
    </td>
</tr>
@endforeach
</tbody>

</table>

</div>
</div>

</div>
</section>

@endsection