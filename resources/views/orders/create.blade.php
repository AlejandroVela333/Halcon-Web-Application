@extends('layouts.app')
@section('title', 'Create order - Halcon')
@section('content')
<div class="page-heading mb-4"><span class="eyebrow">Sales workflow</span><h1 class="mb-1">Create Order</h1><p class="text-muted mb-0">New orders always begin with the Ordered status.</p></div>
<div class="card shadow-sm border-0"><div class="card-body p-4"><form method="POST" action="{{ route('orders.store') }}">@csrf @include('orders._form')</form></div></div>
@endsection
