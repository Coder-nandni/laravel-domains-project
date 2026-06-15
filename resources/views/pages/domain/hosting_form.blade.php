@extends('layouts.web')
<base href="/public">
@section('section')

<div class="content-wrapper">
<section class="content pt-3">
<div class="container-fluid">

<div class="row justify-content-center">
<div class="col-md-8">

<div class="card shadow-lg">

<div class="card-header bg-primary text-white text-center">
<h4 class="mb-0">🖥️ Add Hosting</h4>
</div>

<div class="card-body">

{{-- Success --}}
@if(session('success'))
<div class="alert alert-success">
{{ session('success') }}
</div>
@endif

{{-- Errors --}}
@if ($errors->any())
<div class="alert alert-danger">
@foreach ($errors->all() as $error)
<p class="mb-1">{{ $error }}</p>
@endforeach
</div>
@endif

<form method="POST" action="{{ route('hosting.store') }}">
@csrf


<div class="row">

{{-- ✅ CUSTOMER DROPDOWN (IMPORTANT FIX) --}}
<div class="col-md-12 mb-3">
<label>Select Customer</label>
<select name="customer_id" class="form-control" required>
<option value="">Select Customer</option>
@foreach($customers as $customer)
<option value="{{ $customer->id }}">
{{ $customer->company_name }}
</option>
@endforeach
</select>
</div>

{{-- Hosting Name --}}
<div class="col-md-12 mb-3">
<label>Hosting Name</label>
<input type="text" name="hosting_name" class="form-control" required>
</div>

{{-- Provider --}}
<div class="col-md-12 mb-3">
<label>Provider</label>
<input type="text" name="provider" class="form-control" placeholder="example.com" required>
</div>

{{-- Buy Date --}}
<div class="col-md-6 mb-3">
<label>Buy Date</label>
<input type="date" name="buy_date" class="form-control" required>
</div>

{{-- Year --}}
<div class="col-md-6 mb-3">
<label>Year of Buy</label>
<select name="year_of_buy" class="form-control" required>
<option value="">Select Years</option>
<option value="1">1 Year</option>
<option value="2">2 Years</option>
<option value="3">3 Years</option>
<option value="4">4 Years</option>
<option value="5">5 Years</option>
</select>
</div>

{{-- Renew Date --}}
<div class="col-md-12 mb-3">
<label>Renew Date</label>
<input type="date" name="renew_date" class="form-control" required>
</div>

</div>

<div class="text-center mt-3">
<button type="submit" class="btn btn-primary px-4">
Save Hosting
</button>

<a href="{{ route('hostings.index') }}" class="btn btn-secondary ml-2">
Back
</a>
</div>

</form>

</div>
</div>

</div>
</div>
</div>

</div>
</section>
</div>

{{-- AUTO DATE SCRIPT --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

const buyDateInput = document.querySelector('[name="buy_date"]');
const yearSelect = document.querySelector('[name="year_of_buy"]');
const renewDateInput = document.querySelector('[name="renew_date"]');

function calculateRenewDate() {
let buyDate = buyDateInput.value;
let years = yearSelect.value;

if (buyDate && years) {
let date = new Date(buyDate);
date.setFullYear(date.getFullYear() + parseInt(years));

let formatted = date.getFullYear() + '-' +
String(date.getMonth() + 1).padStart(2, '0') + '-' +
String(date.getDate()).padStart(2, '0');

renewDateInput.value = formatted;
}
}

yearSelect.addEventListener('change', calculateRenewDate);
buyDateInput.addEventListener('change', calculateRenewDate);

});
</script>

@endsection