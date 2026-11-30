@extends('layouts.app')

@section('title', 'Archived order '.$order->invoice_number.' - Halcon')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4"><div class="page-heading"><span class="eyebrow">Archived order detail</span><h1 class="mb-1">{{ $order->invoice_number }}</h1><span class="badge badge-secondary p-2">Archived {{ $order->deleted_at->format('Y-m-d H:i') }}</span></div><a href="{{ route('archived-orders.index') }}" class="btn btn-outline-secondary mt-3 mt-sm-0">Back</a></div>
<div class="card shadow-sm border-0 mb-4"><div class="card-body p-4"><div class="row">
    <div class="col-md-6 col-lg-4 mb-4"><div class="detail-label">Invoice Number</div><div class="detail-value">{{ $order->invoice_number }}</div></div>
    <div class="col-md-6 col-lg-4 mb-4"><div class="detail-label">Customer</div><div class="detail-value">{{ $order->customer->name }}</div></div>
    <div class="col-md-6 col-lg-4 mb-4"><div class="detail-label">Customer Number</div><div class="detail-value">{{ $order->customer->customer_number }}</div></div>
    <div class="col-md-6 col-lg-4 mb-4"><div class="detail-label">Date</div><div class="detail-value">{{ $order->order_date->format('Y-m-d H:i') }}</div></div>
    <div class="col-md-6 col-lg-4 mb-4"><div class="detail-label">Status</div><div class="detail-value">{{ $order->status }}</div></div>
    <div class="col-md-6 col-lg-4 mb-4"><div class="detail-label">Created By</div><div class="detail-value">{{ $order->creator->name }} ({{ $order->creator->role->name }})</div></div>
    <div class="col-12 mb-4"><div class="detail-label">Delivery Address</div><div class="detail-value">{{ $order->delivery_address }}</div></div>
    <div class="col-12"><div class="detail-label">Notes</div><div class="detail-value">{{ $order->notes ?: 'No notes provided.' }}</div></div>
</div></div></div>
<h2 class="h4 mb-3">Materials</h2><div class="table-responsive bg-white border rounded mb-4"><table class="table mb-0"><thead><tr><th>Material</th><th>Quantity</th></tr></thead><tbody>@foreach($order->details as $detail)<tr><td>{{ $detail->material->name }}</td><td>{{ $detail->quantity }}</td></tr>@endforeach</tbody></table></div>
<form action="{{ route('archived-orders.restore', $order->id) }}" method="POST">@csrf @method('PATCH')<button class="btn btn-success">Restore Order</button> <a href="{{ route('archived-orders.index') }}" class="btn btn-outline-secondary">Cancel</a></form>
@endsection
