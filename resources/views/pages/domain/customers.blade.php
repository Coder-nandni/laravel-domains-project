@extends('layouts.web')

@section('section')

<section class="content">
<div class="container-fluid">

<div class="card shadow-sm">

{{-- HEADER --}}
<div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
    <h3 class="card-title mb-0">👥 Customers List</h3>

    <a href="{{ route('customers.create') }}" class="btn btn-info btn-sm">
        + Add Customer
    </a>
</div>

{{-- BODY --}}
<div class="card-body">

{{-- SUCCESS MESSAGE --}}
@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-bordered table-striped text-center align-middle">

<thead class="table-dark">
<tr>
    <th>Sr.No</th>
    <th>Company</th>
    <th>Contact Person</th>
    <th>Mobile</th>
    <th>State</th>
    <th>City</th>
    <th>Pincode</th>
    <th>GST</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

@forelse($customers as $key => $customer)

<tr>

<td>{{ $key + 1 }}</td>

<td>
    <strong>{{ $customer->company_name }}</strong>
</td>

<td>{{ $customer->contact_person }}</td>

<td>
    <span class="badge bg-info text-dark">
        {{ $customer->mobile }}
    </span>
</td>

<td>{{ $customer->state }}</td>

<td>{{ $customer->city }}</td>

<td>{{ $customer->pincode }}</td>

<td>
    @if($customer->gst)
        <span class="badge bg-success">{{ $customer->gst }}</span>
    @else
        <span class="badge bg-secondary">N/A</span>
    @endif
</td>

<td>
    <div class="d-flex justify-content-center gap-2">

        @can('edit customer')
<a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-warning btn-sm">
    Edit
</a>
@endcan

@can('delete customer')
<form method="POST" action="{{ route('customers.destroy', $customer->id) }}">
    @csrf
    @method('DELETE')
    <button class="btn btn-danger btn-sm">Delete</button>
</form>
@endcan

    </div>
</td>

</tr>

@empty

<tr>
    <td colspan="9">No customers found</td>
</tr>

@endforelse

</tbody>

</table>

</div>
</div>

</div>
</section>

@endsection