@extends('layouts.app')
@section('title', 'Edit User')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="/home?tab={{ $user->role }}" class="btn btn-sm" style="background:#f1f5f9;color:var(--muted);border:1px solid var(--border);">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="page-title">Edit User</h1>
                <p class="page-subtitle mb-0">Update account details for {{ $user->name }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4">

                {{-- User info strip --}}
                <div class="d-flex align-items-center gap-3 p-3 mb-4"
                     style="background:#f8fafc;border-radius:10px;border:1px solid var(--border);">
                    <span class="avatar" style="background:#ede9fe;color:#5b21b6;width:42px;height:42px;font-size:.95rem;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                    <div>
                        <div class="fw-semibold">{{ $user->name }}</div>
                        <div style="font-size:.8rem;color:var(--muted);">{{ $user->email }}</div>
                    </div>
                    <span class="role-badge role-{{ $user->role }} ms-auto">{{ ucfirst($user->role) }}</span>
                </div>

                <form method="POST" action="/edit_user/{{ $user->id }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $user->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $user->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">New Password <span style="color:var(--muted);font-weight:400;text-transform:none;">(leave blank to keep current)</span></label>
                        <input type="password" name="password"
                               class="form-control @error('password') is-invalid @enderror"
                               placeholder="Minimum 6 characters">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                            <option value="faculty" {{ old('role', $user->role) === 'faculty' ? 'selected' : '' }}>Faculty</option>
                            <option value="student" {{ old('role', $user->role) === 'student' ? 'selected' : '' }}>Student</option>
                        </select>
                        @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-circle me-2"></i>Update User
                        </button>
                        <a href="/home?tab={{ $user->role }}" class="btn" style="background:#f1f5f9;color:var(--muted);border:1px solid var(--border);">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
