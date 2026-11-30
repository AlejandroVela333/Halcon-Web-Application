@extends('layouts.app')

@section('title', 'Permission denied - Halcon')

@section('content')
<div class="row justify-content-center py-4">
    <div class="col-lg-7">
        <div class="card permission-card border-0 shadow-lg text-center">
            <div class="card-body p-5">
                <div class="permission-code">403</div>
                <span class="eyebrow">Permission required</span>
                <h1 class="h2 mt-2">You do not have permission to view this page.</h1>
                <p class="text-muted mb-4">Your account is active, but this section is not available for your assigned role.</p>
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Back to Dashboard</a>
            </div>
        </div>
    </div>
</div>
@endsection
