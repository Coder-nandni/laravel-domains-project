@extends('layouts.web')
<base href="/public">

@section('section')

<section class="content">
<div class="container-fluid">
<br><br>
<div class="row justify-content-center">
<div class="col-md-8">

<div class="card shadow-lg border-0 rounded-4">

<div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center">
    <h4 class="mb-0">➕ Add Customer</h4>
</div>

<div class="card-body px-4 py-4">

{{-- SUCCESS MESSAGE --}}
@if(session('success')) <div class="alert alert-success">
{{ session('success') }} </div>
@endif

{{-- ERRORS --}}
@if ($errors->any()) <div class="alert alert-danger">
@foreach ($errors->all() as $error) <p class="mb-1">{{ $error }}</p>
@endforeach </div>
@endif

<form method="POST" action="{{ route('customers.store') }}">
@csrf

<div class="row">


<div class="col-md-12 mb-3">
    <label class="form-label">Company Name</label>
    <input type="text" name="company_name" class="form-control shadow-sm" placeholder="Enter company name" required>
</div>

<div class="col-md-6 mb-3">
    <label class="form-label">Contact Person</label>
    <input type="text" name="contact_person" class="form-control shadow-sm" placeholder="Enter contact person" required>
</div>

<div class="col-md-6 mb-3">
    <label class="form-label">Mobile</label>
    <input type="text" name="mobile" class="form-control shadow-sm" placeholder="Enter mobile number" required>
</div>

<div class="col-md-6 mb-3">
    <label class="form-label">State</label>
    <input type="text" name="state" class="form-control shadow-sm" placeholder="Enter state" required>
</div>

<div class="col-md-6 mb-3">
    <label class="form-label">City</label>
    <input type="text" name="city" class="form-control shadow-sm" placeholder="Enter city" required>
</div>

<div class="col-md-6 mb-3">
    <label class="form-label">Pincode</label>
    <input type="text" name="pincode" class="form-control shadow-sm" placeholder="Enter pincode" required>
</div>

<div class="col-md-6 mb-3">
    <label class="form-label">GST (Optional)</label>
    <input type="text" name="gst" class="form-control shadow-sm" placeholder="Enter GST number">
</div>


</div>

<div class="text-center mt-4">
    <button type="submit" class="btn btn-primary px-4 rounded-pill shadow">
        💾 Save Customer
    </button>
    <a href="{{ route('customers.index') }}"
           class="btn btn-secondary px-4 rounded-pill">
            ⬅ Back
    </a>
</div>

</form>

</div>
</div>

</div>
</div>

</div>
</section>

@endsection
