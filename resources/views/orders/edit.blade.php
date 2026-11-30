@extends('layouts.app')
@section('title', 'Edit order - Halcon')
@section('content')
<div class="page-heading mb-4"><span class="eyebrow">Order administration</span><h1 class="mb-1">Edit {{ $order->invoice_number }}</h1><p class="text-muted mb-0">Update order information without changing its process status.</p></div>
<div class="card shadow-sm border-0"><div class="card-body p-4"><form method="POST" action="{{ route('orders.update', $order) }}">@csrf @method('PUT') @include('orders._form')</form></div></div>
@endsection
