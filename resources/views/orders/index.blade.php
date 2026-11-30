@extends('layouts.app')

@section('title', 'Orders - Halcon')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
    <div class="page-heading"><span class="eyebrow">Order operations</span><h1 class="mb-1">Orders</h1><p class="text-muted mb-0">Search, review, and move orders through the authorized process.</p></div>
    @can('create-orders')<a href="{{ route('orders.create') }}" class="btn btn-primary mt-3 mt-md-0">Create Order</a>@endcan
</div>

<div class="card filter-card shadow-sm border-0 mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('orders.index') }}">
            <div class="form-row">
                <div class="form-group col-md-3"><label for="filter_invoice">Invoice Number</label><input id="filter_invoice" name="invoice_number" class="form-control" value="{{ $filters['invoice_number'] ?? '' }}" placeholder="HAL-1001"></div>
                <div class="form-group col-md-3"><label for="filter_customer">Customer Number</label><input id="filter_customer" name="customer_number" class="form-control" value="{{ $filters['customer_number'] ?? '' }}" placeholder="CUST-001"></div>
                <div class="form-group col-md-3"><label for="filter_date">Date</label><input id="filter_date" type="date" name="date" class="form-control" value="{{ $filters['date'] ?? '' }}"></div>
                <div class="form-group col-md-3"><label for="filter_status">Status</label><select id="filter_status" name="status" class="form-control"><option value="">All statuses</option>@foreach($statuses as $status)<option value="{{ $status }}" {{ ($filters['status'] ?? '') === $status ? 'selected' : '' }}>{{ $status }}</option>@endforeach</select></div>
            </div>
            <button class="btn btn-primary" type="submit">Apply Filters</button>
            <a class="btn btn-outline-secondary ml-1" href="{{ route('orders.index') }}">Clear Filters</a>
        </form>
    </div>
</div>

<div class="table-responsive bg-white shadow-sm border rounded">
    <table class="table table-hover mb-0">
        <thead><tr><th>Invoice Number</th><th>Customer</th><th>Customer Number</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        @forelse($orders as $order)
            <tr>
                <td class="font-weight-bold">{{ $order->invoice_number }}</td>
                <td>{{ $order->customer->name }}</td>
                <td>{{ $order->customer->customer_number }}</td>
                <td>{{ $order->order_date->format('Y-m-d H:i') }}</td>
                <td><span class="status-badge status-{{ Str::slug($order->status) }}">{{ $order->status }}</span></td>
                <td class="text-nowrap">
                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">View</a>
                    @can('edit-orders')<a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-outline-primary">Edit</a>@endcan
                    @can('archive-orders')<form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Archive this order?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Archive</button></form>@endcan
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center py-5"><strong>No orders match the selected filters.</strong><br><span class="text-muted">Clear the filters or try different values.</span></td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
