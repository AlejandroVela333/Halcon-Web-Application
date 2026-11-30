@extends('layouts.app')

@section('title', 'Order status - Halcon')

@section('content')
@php
    $deliveryEvidence = $order->evidencePhotos->firstWhere('type', 'Delivery');
@endphp
<div class="d-flex justify-content-between align-items-center mb-3">
    <div class="page-heading"><span class="eyebrow">Public order query</span><h1 class="mb-0">Order Status</h1></div>
    <a href="{{ route('home') }}" class="btn btn-outline-secondary">New Search</a>
</div>
<div class="card shadow-sm border-0 overflow-hidden">
    <div class="card-header bg-white d-flex flex-column flex-sm-row justify-content-between align-items-sm-center p-4">
        <div><span class="detail-label">Invoice Number</span><div class="h4 mb-0">{{ $order->invoice_number }}</div></div>
        <span class="status-badge status-{{ Str::slug($order->status) }} mt-3 mt-sm-0">{{ $order->status }}</span>
    </div>
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-6 mb-4"><div class="detail-label">Customer Number</div><div class="detail-value">{{ $order->customer->customer_number }}</div></div>
            <div class="col-md-6 mb-4"><div class="detail-label">Customer</div><div class="detail-value">{{ $order->customer->name }}</div></div>
            <div class="col-md-6 mb-4"><div class="detail-label">Order Date</div><div class="detail-value">{{ $order->order_date->format('Y-m-d H:i') }}</div></div>
            <div class="col-md-6 mb-4"><div class="detail-label">{{ $order->status === 'Delivered' ? 'Delivery Date' : 'Status Updated' }}</div><div class="detail-value">{{ $order->status === 'Delivered' && optional($deliveryEvidence)->uploaded_at ? $deliveryEvidence->uploaded_at->format('Y-m-d H:i') : $order->updated_at->format('Y-m-d H:i') }}</div></div>
            <div class="col-12 mb-4"><div class="detail-label">Delivery Address</div><div class="detail-value">{{ $order->delivery_address }}</div></div>
            <div class="col-12"><div class="detail-label">Order Information</div><ul class="mb-0 pl-3">@foreach($order->details as $detail)<li>{{ $detail->material->name }} &mdash; Quantity: {{ $detail->quantity }}</li>@endforeach</ul></div>
        </div>
        @if($order->status === 'Delivered' && $deliveryEvidence)
            <hr>
            <h2 class="h5">Delivery Evidence</h2>
            <img src="{{ asset('storage/'.$deliveryEvidence->file_path) }}" class="img-fluid rounded border" alt="Delivery evidence for invoice {{ $order->invoice_number }}">
        @endif
    </div>
</div>
@endsection
