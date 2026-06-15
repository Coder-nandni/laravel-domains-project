@extends('layouts.web')
<base href="/public">
@section('section')

<section class="content">
    <br><br>
<div class="container-fluid d-flex justify-content-center">

<div class="col-md-8">

<div class="card shadow border-0 rounded-4">


<!-- HEADER -->
<div class="card-header text-white text-center rounded-top-4"
     style="background: linear-gradient(90deg, #ffc107, #ff9800);">
    <h4 class="mb-0">✏️ Edit Customer</h4>
</div>

<!-- BODY -->
<div class="card-body px-4 py-4">

    {{-- SUCCESS --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- ERRORS --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p class="mb-1">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('customers.update', $customer->id) }}">
    @csrf
    @method('PUT')

    <div class="row">

        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Company Name</label>
            <input type="text" name="company_name" class="form-control shadow-sm"
                   value="{{ $customer->company_name }}" required>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Contact Person</label>
            <input type="text" name="contact_person" class="form-control shadow-sm"
                   value="{{ $customer->contact_person }}" required>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Mobile</label>
            <input type="text" name="mobile" class="form-control shadow-sm"
                   value="{{ $customer->mobile }}" required>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">State</label>
            <input type="text" name="state" class="form-control shadow-sm"
                   value="{{ $customer->state }}" required>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">City</label>
            <input type="text" name="city" class="form-control shadow-sm"
                   value="{{ $customer->city }}" required>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Pincode</label>
            <input type="text" name="pincode" class="form-control shadow-sm"
                   value="{{ $customer->pincode }}" required>
        </div>

        <div class="col-md-12 mb-3">
            <label class="form-label fw-semibold">GST (Optional)</label>
            <input type="text" name="gst" class="form-control shadow-sm"
                   value="{{ $customer->gst }}">
        </div>

    </div>

    <!-- BUTTONS -->
    <div class="text-center mt-4">
        <button type="submit" class="btn btn-warning px-4 rounded-pill shadow-sm me-2">
            🔄 Update Customer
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
</section>

@endsection
