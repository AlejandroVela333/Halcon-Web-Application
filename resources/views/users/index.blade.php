@extends('layouts.app')
@section('title', 'Users - Halcon')
@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center mb-4"><div class="page-heading"><span class="eyebrow">Administrator only</span><h1 class="mb-1">Users</h1><p class="text-muted mb-0">Manage access, account status, and business roles.</p></div><a href="{{ route('users.create') }}" class="btn btn-primary mt-3 mt-sm-0">Create User</a></div>
<div class="table-responsive bg-white shadow-sm border rounded">
<table class="table table-striped mb-0">
    <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    @forelse($users as $user)
        <tr><td class="font-weight-bold">{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->role->name }}</td><td><span class="badge badge-{{ $user->is_active ? 'success' : 'secondary' }} p-2">{{ $user->is_active ? 'Active' : 'Inactive' }}</span></td><td><a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary">Edit</a></td></tr>
    @empty<tr><td colspan="5">No users found.</td></tr>@endforelse
    </tbody>
</table>
</div>
@endsection
