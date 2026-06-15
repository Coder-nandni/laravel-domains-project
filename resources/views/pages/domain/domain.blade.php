@extends('layouts.web')

@section('section')

<section class="content">
<div class="container-fluid">

<div class="card shadow-sm">

{{-- HEADER --}}
<div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
    <h3 class="card-title mb-0">🌐 Domain List</h3>

    <a href="{{ route('domains.create') }}" class="btn btn-info btn-sm">
        + Add Domain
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
    <th>Customer</th>
    <th>Domain</th>
    <th>Buy Date</th>
    <th>Years</th>
    <th>Renew Date</th>
    <th>Days Left</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

@forelse($domains as $key => $domain)

@php
    $rawDays = $domain->days_left;
    $days = (int) round($rawDays);

    $totalDays = 365 * $domain->year_of_buy;
    $usedDays = $totalDays - $days;
    $progress = ($totalDays > 0) ? ($usedDays / $totalDays) * 100 : 0;

    $progress = max(0, min(100, $progress));
@endphp

<tr>

<td>{{ $key + 1 }}</td>

<td>{{ $domain->customer->company_name ?? 'N/A' }}</td>

<td><strong>{{ $domain->domain_name }}</strong></td>

<td>{{ $domain->buy_date }}</td>

<td>{{ $domain->year_of_buy }}</td>

<td>
    {{ \Carbon\Carbon::parse($domain->buy_date)
        ->addYears((int)$domain->year_of_buy)
        ->format('Y-m-d') }}
</td>

{{-- DAYS LEFT --}}
<td>
    @if($rawDays < 0)
        <span class="badge bg-dark">Expired</span>

    @elseif($days <= 30)
        <span class="badge bg-warning text-dark">
            {{ $days }} days
        </span>

    @else
        <span class="badge bg-success">
            {{ $days }} days
        </span>
    @endif
</td>

{{-- STATUS + PROGRESS --}}
<td>

    {{-- STATUS --}}
    @if($rawDays < 0)
        <span class="badge bg-dark">Expired</span>

    @elseif($days <= 5)
        <span class="badge bg-danger">Danger</span>

    @elseif($days <= 10)
        <span class="badge bg-warning text-dark">Warning</span>

    @elseif($days <= 15)
        <span class="badge bg-info text-dark">Alert</span>

    @else
        <span class="badge bg-success">Safe</span>
    @endif

    {{-- PROGRESS BAR --}}
    <div class="progress mt-2" style="height:6px;">
        <div class="progress-bar 
            @if($days <= 5) bg-danger
            @elseif($days <= 10) bg-warning
            @elseif($days <= 15) bg-info
            @else bg-success
            @endif"
            style="width: {{ $progress }}%;">
        </div>
    </div>

</td>

{{-- ACTION --}}
<td>
    
    <div class="d-flex justify-content-center gap-2">
         @can('edit domain')
        <a href="{{ route('domains.edit', $domain->id) }}" 
           class="btn btn-sm btn-warning">
           Edit
        </a>
    @endcan
    @can('delete domain')
        <form action="{{ route('domains.delete', $domain->id) }}" 
              method="POST">
            @csrf
            @method('DELETE')

            <button class="btn btn-sm btn-danger"
                onclick="return confirm('Delete this domain?')">
                Delete
            </button>
        </form>
    @endcan
    </div>
</td>

</tr>

@empty

<tr>
    <td colspan="9">No domains found</td>
</tr>

@endforelse

</tbody>

</table>

</div>
</div>

</div>
</section>

@endsection