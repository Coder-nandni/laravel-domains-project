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
     style="background: linear-gradient(90deg, #1e90ff, #007bff);">
    <h4 class="mb-0">🌐 Add Domain</h4>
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

    <form method="POST" action="{{ route('domain.store') }}">
    @csrf
    
    <!-- Customer -->
    <div class="mb-3">
        <label class="form-label fw-semibold">Customer</label>
        <select name="customer_id" class="form-control shadow-sm" required>
            <option value="">Select Customer</option>
            @foreach($customers as $customer)
                <option value="{{ $customer->id }}">
                    {{ $customer->company_name }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Domain -->
    <div class="mb-3">
        <label class="form-label fw-semibold">Domain</label>
        <input type="text" name="domain" class="form-control shadow-sm"
               placeholder="example.com" required>
    </div>

    <!-- Row -->
    <div class="row">
        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Buy Date</label>
            <input type="date" name="buy_date" class="form-control shadow-sm" required>
        </div>

        <div class="col-md-6 mb-3">
            <label class="form-label fw-semibold">Year of Buy</label>
            <select name="year_of_buy" class="form-control shadow-sm" required>
                <option value="">Select Years</option>
                <option value="1">1 Year</option>
                <option value="2">2 Years</option>
                <option value="3">3 Years</option>
                <option value="4">4 Years</option>
                <option value="5">5 Years</option>
            </select>
        </div>
    </div>

    <!-- Renew -->
    <div class="mb-4">
        <label class="form-label fw-semibold">Renew Date</label>
        <input type="date" name="renew_date" class="form-control shadow-sm" required>
    </div>

    <!-- BUTTONS -->
    <div class="text-center mt-4">
        <button type="submit"
                class="btn btn-primary px-4 rounded-pill shadow-sm me-2">
            💾 Save Domain
        </button>

        <a href="{{ route('domains.index') }}"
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

<!-- AUTO RENEW DATE SCRIPT -->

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
            let y = parseInt(years);

            date.setFullYear(date.getFullYear() + y);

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
