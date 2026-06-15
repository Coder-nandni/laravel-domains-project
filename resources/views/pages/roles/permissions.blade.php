@extends('layouts.web')

@section('section')

<div class="card shadow-sm">
<div class="card-header bg-dark text-white">
    <h3>Permissions for: {{ $role->name }}</h3>
</div>

<div class="card-body">

<form method="POST" action="{{ route('roles.permissions.update',$role->id) }}">
@csrf

<div class="container">

@foreach($permissions as $group => $groupPermissions)

    <div class="card mb-3">
        <div class="card-header bg-dark text-white">
            <strong>{{ $group }}</strong>
        </div>

        <div class="card-body">
            <div class="row">

                @foreach($groupPermissions as $permission)
                <div class="col-md-3 mb-3">

                    <div class="form-check">
                        <input class="form-check-input"
                               type="checkbox"
                               name="permissions[]"
                               value="{{ $permission->name }}"
                               id="{{ $permission->id }}"
                        {{ $role->permissions->contains('name', $permission->name) ? 'checked' : '' }}

                        <label class="form-check-label" for="{{ $permission->id }}">
                            {{ ucfirst($permission->name) }}
                        </label>
                    </div>

                </div>
                @endforeach

            </div>
        </div>
    </div>

@endforeach

<button class="btn btn-success">Save Permissions</button>

</div>



</form>

</div>
</div>

@endsection