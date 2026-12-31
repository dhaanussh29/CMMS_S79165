@extends('layouts.app')

@section('content')
<div class="row mb-4">
    <div class="col-md-12">
        <div class="page-header">
            <h1><i class="fa fa-user-edit me-2"></i> Edit User</h1>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card bg-white">
            <div class="card-header">
                <h4>Edit User Account: {{ $user->name }}</h4>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.user-update', $user->id) }}">
                    @csrf @method('PUT')

                    <div class="row mb-3">
                        <label class="col-form-label required">Name</label>
                        <div class="col-sm-10">
                            <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-form-label required">Email</label>
                        <div class="col-sm-10">
                            <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-form-label">Password</label>
                        <div class="col-sm-10">
                            @if($user->id !== auth()->id())
                                <input type="password" name="password" class="form-control" minlength="8">
                                <small class="text-muted">Leave blank to keep current password</small>
                            @else
                                <p class="text-danger">Administrators cannot change their own password through this form.</p>
                            @endif>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <label class="col-form-label required">Role</label>
                        <div class="col-sm-10">
                            <select name="role" class="form-select" required>
                                <option value="chief_engineer" {{ $user->role === 'chief_engineer' ? 'selected' : '' }}>Chief Engineer</option>
                                <option value="technician" {{ $user->role === 'technician' ? 'selected' : '' }}>Senior Technician</option>
                                <option value="viewer" {{ $user->role === 'viewer' ? 'selected' : '' }}>Vessel Viewer</option>
                            </select>
                        </div>
                    </div>

                    <input type="hidden" name="preserve_role" value="{{ $user->role }}">

                    <div class="row mt-3">
                        <div class="col-sm-10 offset-sm-2">
                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-save me-1"></i> Update User
                            </button>
                            @if(auth()->user()->id !== $user->id)
                                <a href="{{ route('admin.users') }}" class="btn btn-secondary">
                                    <i class="fa fa-arrow-left me-1"></i> Cancel
                                </a>
                            @else
                                <span class="text-muted">Cannot edit own account through this interface</span>
                            @endif
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection