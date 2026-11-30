@extends('layouts.app')

@section('title', 'Order '.$order->invoice_number.' - Halcon')

@section('content')
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-4">
    <div class="page-heading"><span class="eyebrow">Order detail</span><h1 class="mb-1">{{ $order->invoice_number }}</h1><span class="status-badge status-{{ Str::slug($order->status) }}">{{ $order->status }}</span></div>
    <div class="page-actions mt-3 mt-lg-0">
        @can('edit-orders')<a href="{{ route('orders.edit', $order) }}" class="btn btn-primary">Edit</a>@endcan
        @can('archive-orders')<form action="{{ route('orders.destroy', $order) }}" method="POST" class="d-inline" onsubmit="return confirm('Archive this order?')">@csrf @method('DELETE')<button class="btn btn-outline-danger ml-1">Archive</button></form>@endcan
        <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary ml-1">Back</a>
    </div>
</div>

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-6 col-lg-4 mb-4"><div class="detail-label">Invoice Number</div><div class="detail-value">{{ $order->invoice_number }}</div></div>
            <div class="col-md-6 col-lg-4 mb-4"><div class="detail-label">Customer</div><div class="detail-value">{{ $order->customer->name }}</div></div>
            <div class="col-md-6 col-lg-4 mb-4"><div class="detail-label">Customer Number</div><div class="detail-value">{{ $order->customer->customer_number }}</div></div>
            <div class="col-md-6 col-lg-4 mb-4"><div class="detail-label">Date</div><div class="detail-value">{{ $order->order_date->format('Y-m-d H:i') }}</div></div>
            <div class="col-md-6 col-lg-4 mb-4"><div class="detail-label">Status</div><div class="detail-value">{{ $order->status }}</div></div>
            <div class="col-md-6 col-lg-4 mb-4"><div class="detail-label">Created By</div><div class="detail-value">{{ $order->creator->name }} <small class="text-muted">({{ $order->creator->role->name }})</small></div></div>
            <div class="col-12 mb-4"><div class="detail-label">Delivery Address</div><div class="detail-value">{{ $order->delivery_address }}</div></div>
            <div class="col-12"><div class="detail-label">Notes</div><div class="detail-value">{{ $order->notes ?: 'No notes provided.' }}</div></div>
        </div>
    </div>
</div>

@can('update-order-status', $order)
<div class="action-panel p-4 mb-4">
    <div class="row align-items-center">
        <div class="col-lg-7"><span class="eyebrow">Authorized next step</span><h2 class="h4 mb-1">Move to {{ $order->nextStatus() }}</h2><p class="text-muted mb-3 mb-lg-0">Only the next valid status in the order cycle can be selected.</p></div>
        <div class="col-lg-5">
            <form method="POST" action="{{ route('orders.status', $order) }}" enctype="multipart/form-data">@csrf @method('PATCH')
                <input type="hidden" name="status" value="{{ $order->nextStatus() }}">
                @if(Auth::user()->hasRole('Route') && $order->nextStatus() === 'Delivered')
                    <div class="form-group"><label for="delivery_photo">Delivery Photograph</label><input id="delivery_photo" type="file" name="evidence_photo" class="form-control-file" accept="image/jpeg,image/png,image/webp" capture="environment" required><small class="form-text text-muted">Required to complete delivery. JPG, PNG or WebP, maximum 5 MB.</small></div>
                @endif
                <button class="btn btn-primary btn-block" type="submit">Update to {{ $order->nextStatus() }}</button>
            </form>
        </div>
    </div>
</div>
@endcan

@can('upload-evidence', $order)
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <span class="eyebrow">Route personnel only</span><h2 class="h4 mt-1">Upload Photographic Evidence</h2>
        <form method="POST" action="{{ route('orders.evidence', $order) }}" enctype="multipart/form-data" class="row align-items-end">@csrf
            <div class="form-group col-md-8 mb-md-0"><label for="evidence_photo">Photograph</label><input id="evidence_photo" type="file" name="evidence_photo" class="form-control-file" accept="image/jpeg,image/png,image/webp" capture="environment" required><small class="form-text text-muted">JPG, PNG or WebP, maximum 5 MB.</small></div>
            <div class="col-md-4"><button class="btn btn-outline-primary btn-block" type="submit">Upload Evidence</button></div>
        </form>
    </div>
</div>
@endcan

<h2 class="h4 mb-3">Materials</h2>
<div class="table-responsive bg-white border rounded mb-4"><table class="table mb-0"><thead><tr><th>Material</th><th>Quantity</th></tr></thead><tbody>@foreach($order->details as $detail)<tr><td>{{ $detail->material->name }}</td><td>{{ $detail->quantity }}</td></tr>@endforeach</tbody></table></div>

<h2 class="h4 mb-3">Evidence Photos</h2>
<div class="row">
    @forelse($order->evidencePhotos as $evidence)
        <div class="col-md-6 mb-4"><div class="card border-0 shadow-sm overflow-hidden"><img src="{{ asset('storage/'.$evidence->file_path) }}" class="evidence-image" alt="{{ $evidence->type }} evidence"><div class="card-body"><strong>{{ $evidence->type }}</strong><br><small class="text-muted">{{ $evidence->uploaded_at->format('Y-m-d H:i') }} by {{ $evidence->uploader->name }}</small></div></div></div>
    @empty
        <div class="col-12"><div class="alert alert-light border">No photographic evidence has been uploaded.</div></div>
    @endforelse
</div>
@endsection
