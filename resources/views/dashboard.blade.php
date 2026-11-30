@extends('layouts.app')

@section('title', 'Dashboard - Halcon')

@section('content')
<div class="page-heading mb-4">
    <span class="eyebrow">{{ Auth::user()->role->name }} workspace</span>
    <h1 class="mb-2">Dashboard</h1>
    <p class="text-muted mb-0">Choose a section to continue managing the Halcon order process.</p>
</div>
<div class="row">
    @can('manage-users')
        <div class="col-md-6 col-xl-4 mb-4"><div class="card dashboard-card shadow-sm h-100"><div class="card-body p-4"><span class="section-icon">U</span><h2 class="h4 mt-4">Users</h2><p class="text-muted">{{ $activeUsers }} active users. Create accounts, assign roles, and control access.</p><a href="{{ route('users.index') }}" class="btn btn-primary">Manage Users</a></div></div></div>
    @endcan
    @can('view-orders')
        <div class="col-md-6 col-xl-4 mb-4"><div class="card dashboard-card shadow-sm h-100"><div class="card-body p-4"><span class="section-icon">O</span><h2 class="h4 mt-4">Orders</h2><p class="text-muted">{{ $openOrders }} open orders currently moving through the delivery cycle.</p><a href="{{ route('orders.index') }}" class="btn btn-primary">View Orders</a></div></div></div>
    @endcan
    @can('view-archived-orders')
        <div class="col-md-6 col-xl-4 mb-4"><div class="card dashboard-card shadow-sm h-100"><div class="card-body p-4"><span class="section-icon">A</span><h2 class="h4 mt-4">Archived Orders</h2><p class="text-muted">{{ $archivedOrders }} archived orders available for review or restoration.</p><a href="{{ route('archived-orders.index') }}" class="btn btn-primary">View Archive</a></div></div></div>
    @endcan
</div>
@endsection
