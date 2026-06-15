@extends('layouts.web')

<base href="/public">

@section('section')

<section class="content">
    <br><br>
<div class="container-fluid d-flex justify-content-center">

<div class="col-md-7">

<div class="card shadow border-0 rounded-4">

<!-- HEADER -->
<div class="card-header text-white text-center rounded-top-4"
     style="background: linear-gradient(90deg, #ffc107, #ff9800);">
    <h4 class="mb-0">✏️ Edit Hosting</h4>
</div>

<!-- BODY -->
<div class="card-body px-4 py-4">

    <form method="POST" action="{{ route('hosting.update', $hosting->id) }}">
    @csrf

    <!-- Customer -->
    <div class="mb-3">
        <label class="form-label fw-semibold">Customer</label>
        <select name="customer_id" class="form-control shadow-sm" required>
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}"
                    {{ $customer->id == $hosting->customer_id ? 'selected' : '' }}>
                    {{ $customer->company_name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Domain -->
    <div class="mb-3">
        <label class="form-label fw-semibold">Hosting</label>
        <input type="text" name="hosting"
               value="{{ $hosting->hosting }}"
               class="form-control shadow-sm" required>
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Provider</label>
        <input type="text" name="provider"
               value="{{ $hosting->hosting }}"
               class="form-control shadow-sm" required>
    </div>
    

    <!-- Row -->
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Buy Date</label>
            <input type="date" name="buy_date"
                   value="{{ $hosting->buy_date }}"
                   class="form-control shadow-sm" required>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Year of Buy</label>
            <select name="year_of_buy" class="form-control shadow-sm" required>
                @for($i=1; $i<=5; $i++)
                    <option value="{{ $i }}"
                        {{ $hosting->year_of_buy == $i ? 'selected' : '' }}>
                        {{ $i }} {{ $i == 1 ? 'Year' : 'Years' }}
                    </option>
                @endfor
            </select>
        </div>
    </div>

    <!-- Renew -->
    <div class="mb-4">
        <label class="form-label fw-semibold">Renew Date</label>
        <input type="date" name="renew_date"
               value="{{ \Carbon\Carbon::parse($hosting->renew_date)->format('Y-m-d') }}"
               class="form-control shadow-sm" required>
    </div>

    <!-- BUTTONS -->
    <div class="text-center mt-4">
        <button type="submit"
                class="btn btn-warning px-4 rounded-pill shadow-sm me-2">
            🔄 Update Hosting
        </button>

        <a href="{{ route('hostings.index') }}"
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
