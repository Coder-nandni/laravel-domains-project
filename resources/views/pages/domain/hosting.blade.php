@extends('layouts.web')

@section('section')

<section class="content">
<div class="container-fluid">

<div class="card shadow-sm">
<div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
    <h3 class="card-title mb-0">🌐 Hosting List</h3>

    <a href="{{ route('hostings.create') }}" class="btn btn-info btn-sm">
        + Add Hosting
    </a>
</div>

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
    <th>Hosting</th>
    <th>Provider</th>
    <th>Buy Date</th>
    <th>Years</th>
    <th>Renew Date</th>
    <th>Days Left</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>

<tbody>

@forelse($hostings as $key => $hosting)

@php
    $buy = \Carbon\Carbon::parse($hosting->buy_date);
    $expiry = $buy->copy()->addYears((int)$hosting->year_of_buy);

    $rawDays = now()->diffInDays($expiry, false);

    $days = (int) round($rawDays);

    $totalDays = $buy->diffInDays($expiry);
    $usedDays = $totalDays - $days;

    $progress = ($totalDays > 0) ? ($usedDays / $totalDays) * 100 : 0;
    $progress = max(0, min(100, $progress));
@endphp

<tr>

<td>{{ $key + 1 }}</td>

<td>{{ $hosting->customer->company_name ?? 'N/A' }}</td>

<td>{{ $hosting->hosting_name }}</td>

<td>{{ $hosting->provider }}</td>

<td>{{ $hosting->buy_date }}</td>

<td>{{ $hosting->year_of_buy }}</td>

<td>{{ \Carbon\Carbon::parse($hosting->calculated_renew)->format('Y-m-d') }}</td>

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
         @can('edit hosting')
        <a href="{{ route('hostings.edit', $hosting->id) }}" 
           class="btn btn-sm btn-warning">
           Edit
        </a>
        @endcan
         @can('edit hosting')
        <form action="{{ route('hostings.delete', $hosting->id) }}" 
              method="POST">
            @csrf
            @method('DELETE')

            <button class="btn btn-sm btn-danger"
                onclick="return confirm('Delete this hosting?')">
                Delete
            </button>
        </form>
        @endcan

    </div>
</td>

</tr>

@empty

<tr>
    <td colspan="10">No Hosting Records Found</td>
</tr>

@endforelse

</tbody>
</table>

</div>
</div>

</div>
</section>

@endsection