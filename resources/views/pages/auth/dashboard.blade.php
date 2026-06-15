@extends('layouts.web')
@section('section')

<section class="content">
<div class="container-fluid">

<div class="row">

{{-- ✅ CUSTOMERS --}}
@can('view customer')
<div class="col-lg-3 col-6">
  <div class="small-box bg-info">
    <div class="inner">
      <h3>{{ $totalCustomers }}</h3>
      <p>Total Customers</p>
    </div>
    <div class="icon">
      <i class="ion ion-person"></i>
    </div>
    <a href="{{ route('customers.index') }}" class="small-box-footer">
      More info <i class="fas fa-arrow-circle-right"></i>
    </a>
  </div>
</div>
@endcan


{{-- ✅ DOMAINS --}}
@can('view domain')
<div class="col-lg-3 col-6">
  <div class="small-box bg-success">
    <div class="inner">
      <h3>{{ $totalDomains }}</h3>
      <p>Total Domains</p>
    </div>
    <div class="icon">
      <i class="ion ion-earth"></i>
    </div>
    <a href="{{ route('domains.index') }}" class="small-box-footer">
      More info <i class="fas fa-arrow-circle-right"></i>
    </a>
  </div>
</div>
@endcan


{{-- ✅ HOSTING --}}
@can('view hosting')
<div class="col-lg-3 col-6">
  <div class="small-box bg-warning">
    <div class="inner">
      <h3>{{ $totalHostings }}</h3>
      <p>Total Hostings</p>
    </div>
    <div class="icon">
      <i class="ion ion-cloud"></i>
    </div>
    <a href="{{ route('hostings.index') }}" class="small-box-footer">
      More info <i class="fas fa-arrow-circle-right"></i>
    </a>
  </div>
</div>
@endcan


{{-- ✅ EXPIRING (only if any permission exists) --}}
@if(auth('admin')->user()->can('view domain') || auth('admin')->user()->can('view hosting'))
<div class="col-lg-3 col-6">
  <div class="small-box bg-danger">
    <div class="inner">
      <h3>{{ $expiringDomains + $expiringHostings }}</h3>
      <p>Expiring Soon</p>
    </div>
    <div class="icon">
      <i class="ion ion-alert"></i>
    </div>
    <a href="#" class="small-box-footer">
      More info <i class="fas fa-arrow-circle-right"></i>
    </a>
  </div>
</div>
@endif

</div>


{{-- 📊 GRAPH (only for domain permission) --}}
@can('view domain')
<div class="card mt-4">
  <div class="card-header">
    <h3 class="card-title">Domain Growth</h3>
  </div>
  <div class="card-body">
    <canvas id="domainChart"></canvas>
  </div>
</div>
@endcan


</div>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



@endsection