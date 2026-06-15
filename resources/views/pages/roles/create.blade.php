@extends('layouts.web')

@section('section')

<section class="content">
<div class="container-fluid">

<div class="card shadow-sm">

<div class="card-header bg-dark text-white">
    <h3>Add Role</h3>
</div>

<div class="card-body">

<form action="{{ route('roles.store') }}" method="POST">
@csrf

<div class="mb-3">
    <label>Role Name</label>
    <input type="text" name="name" class="form-control" required>
</div>

<button class="btn btn-success">Save</button>
<a href="{{ route('roles.index') }}" class="btn btn-secondary">Back</a>

</form>

</div>
</div>

</div>
</section>

@endsection