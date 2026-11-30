@extends('layouts.app')

@section('title', 'Track an order - Halcon')

@section('content')
<div class="welcome-shell">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-4 mb-lg-0 pr-lg-5">
            <span class="eyebrow">Reliable order visibility</span>
            <h1 class="welcome-title">Track your Halcon order with confidence.</h1>
            <p class="lead text-muted">Use the two identifiers on your sales document to securely check the current status of your order.</p>
            <div class="d-flex flex-wrap mt-4 text-muted small">
                <span class="feature-chip">Public access</span>
                <span class="feature-chip">Current status</span>
                <span class="feature-chip">Delivery evidence</span>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card search-card border-0 shadow-lg">
                <div class="card-body p-4 p-md-5">
                    <h2 class="h3 mb-2">Find your order</h2>
                    <p class="text-muted mb-4">Both values must belong to the same order.</p>
                    <form action="{{ route('orders.track') }}" method="GET">
                        <div class="form-group">
                            <label for="customer_number">Customer Number</label>
                            <input id="customer_number" name="customer_number" type="text" value="{{ old('customer_number') }}"
                                   class="form-control form-control-lg @error('customer_number') is-invalid @enderror" maxlength="30" placeholder="e.g. CUST-001" required>
                            @error('customer_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="form-group">
                            <label for="invoice_number">Invoice Number</label>
                            <input id="invoice_number" name="invoice_number" type="text" value="{{ old('invoice_number') }}"
                                   class="form-control form-control-lg @error('invoice_number') is-invalid @enderror" maxlength="30" placeholder="e.g. HAL-1001" required>
                            @error('invoice_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button class="btn btn-primary btn-lg btn-block mt-4" type="submit">Search</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
