@extends('layouts.app')
@section('title', 'Create user - Halcon')
@section('content')
<div class="page-heading mb-4"><span class="eyebrow">User administration</span><h1 class="mb-1">Create User</h1><p class="text-muted mb-0">Assign one of the existing business roles and initial access status.</p></div><div class="card shadow-sm border-0"><div class="card-body p-4"><form method="POST" action="{{ route('users.store') }}">@csrf @include('users._form')</form></div></div>
@endsection
