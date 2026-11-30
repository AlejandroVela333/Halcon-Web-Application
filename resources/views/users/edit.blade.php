@extends('layouts.app')
@section('title', 'Edit user - Halcon')
@section('content')
<div class="page-heading mb-4"><span class="eyebrow">User administration</span><h1 class="mb-1">Edit User</h1><p class="text-muted mb-0">Update {{ $user->name }}'s role, profile, or account status.</p></div><div class="card shadow-sm border-0"><div class="card-body p-4"><form method="POST" action="{{ route('users.update', $user) }}">@csrf @method('PUT') @include('users._form')</form></div></div>
@endsection
