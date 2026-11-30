@extends('layouts.app')

@section('title', 'Archived Orders - Halcon')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4"><div class="page-heading"><span class="eyebrow">Administrator only</span><h1 class="mb-1">Archived Orders</h1><p class="text-muted mb-0">Review and restore logically deleted orders.</p></div><a href="{{ route('orders.index') }}" class="btn btn-outline-secondary mt-3 mt-sm-0">Back to Orders</a></div>
<div class="table-responsive bg-white shadow-sm border rounded"><table class="table table-hover mb-0"><thead><tr><th>Invoice Number</th><th>Customer</th><th>Customer Number</th><th>Status</th><th>Archived At</th><th>Actions</th></tr></thead><tbody>
@forelse($orders as $order)
    <tr><td class="font-weight-bold">{{ $order->invoice_number }}</td><td>{{ $order->customer->name }}</td><td>{{ $order->customer->customer_number }}</td><td><span class="status-badge status-{{ Str::slug($order->status) }}">{{ $order->status }}</span></td><td>{{ $order->deleted_at->format('Y-m-d H:i') }}</td><td class="text-nowrap"><a href="{{ route('archived-orders.show', $order->id) }}" class="btn btn-sm btn-outline-secondary">View</a> <form action="{{ route('archived-orders.restore', $order->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Restore this order?')">@csrf @method('PATCH')<button class="btn btn-sm btn-success">Restore</button></form></td></tr>
@empty
    <tr><td colspan="6" class="text-center py-5"><strong>No archived orders found.</strong><br><span class="text-muted">Archived orders will appear here.</span></td></tr>
@endforelse
</tbody></table></div>
@endsection
