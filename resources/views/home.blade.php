@extends('layouts.app')

@section('title', auth()->user()->role === 'faculty' ? 'Student Management' : 'User Management')

@section('content')

@php $authUser = auth()->user(); @endphp

{{-- ── Page Header ── --}}
<div class="page-header d-flex justify-content-between align-items-start">
    <div>
        <h1 class="page-title">
            @if ($authUser->role === 'faculty')
                Student Management
            @else
                User Management
            @endif
        </h1>
        <p class="page-subtitle">
            @if ($authUser->role === 'faculty')
                View and manage subject assignments for students
            @else
                Manage faculty and student accounts
            @endif
        </p>
    </div>
    @if ($authUser->role === 'admin')
        <a href="/add" class="btn btn-primary d-flex align-items-center gap-2">
            <i class="bi bi-person-plus-fill"></i> Add User
        </a>
    @endif
</div>

{{-- ── Admin: Faculty / Student Tabs ── --}}
@if ($authUser->role === 'admin')
    <ul class="nav nav-tabs">
        <li class="nav-item">
            <a class="nav-link {{ $tab === 'faculty' ? 'active' : '' }}" href="/home?tab=faculty">
                <i class="bi bi-person-badge me-1"></i>
                Faculty
                <span class="badge ms-1" style="background:{{ $tab === 'faculty' ? 'var(--primary)' : '#e2e8f0' }};color:{{ $tab === 'faculty' ? '#fff' : 'var(--muted)' }};font-size:.7rem;">
                    {{ $facultyCount }}
                </span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ $tab === 'student' ? 'active' : '' }}" href="/home?tab=student">
                <i class="bi bi-mortarboard me-1"></i>
                Students
                <span class="badge ms-1" style="background:{{ $tab === 'student' ? 'var(--primary)' : '#e2e8f0' }};color:{{ $tab === 'student' ? '#fff' : 'var(--muted)' }};font-size:.7rem;">
                    {{ $studentCount }}
                </span>
            </a>
        </li>
    </ul>
@endif

{{-- ── Users Table ── --}}
<div class="card table-card">
    <table class="table">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Email</th>
                <th>Role</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($users as $index => $user)
                <tr>
                    <td class="text-muted" style="width:50px;">{{ $index + 1 }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="avatar" style="background:#ede9fe;color:#5b21b6;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </span>
                            <span class="fw-semibold">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td style="color:var(--muted);">{{ $user->email }}</td>
                    <td>
                        <span class="role-badge role-{{ $user->role }}">{{ ucfirst($user->role) }}</span>
                    </td>
                    <td>
                        <div class="d-flex gap-1 flex-wrap">

                            {{-- View subjects --}}
                            <a href="/user_subjects/{{ $user->id }}"
                               class="btn btn-sm btn-icon"
                               style="background:#eff6ff;color:#2563eb;border:1px solid #bfdbfe;"
                               title="View Subjects">
                                <i class="bi bi-journal-bookmark"></i>
                            </a>

                            {{-- Assign subject --}}
                            {{-- Admin assigns to faculty; Faculty assigns to students --}}
                            @if (
                                ($authUser->role === 'admin' && $user->role === 'faculty') ||
                                ($authUser->role === 'faculty' && $user->role === 'student')
                            )
                                <a href="/add_user_subject/{{ $user->id }}"
                                   class="btn btn-sm btn-icon"
                                   style="background:#f0fdf4;color:#16a34a;border:1px solid #bbf7d0;"
                                   title="Assign Subject">
                                    <i class="bi bi-plus-circle"></i>
                                </a>
                            @endif

                            {{-- Edit & Delete (admin only, not self) --}}
                            @if ($authUser->role === 'admin' && $authUser->id !== $user->id)
                                <a href="/edit_user/{{ $user->id }}"
                                   class="btn btn-sm btn-icon"
                                   style="background:#fffbeb;color:#d97706;border:1px solid #fde68a;"
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="/delete_user/{{ $user->id }}"
                                   class="btn btn-sm btn-icon"
                                   style="background:#fef2f2;color:#dc2626;border:1px solid #fecaca;"
                                   title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            @endif

                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        <div class="empty-state">
                            <i class="bi bi-people"></i>
                            <p class="mb-0">
                                @if ($authUser->role === 'admin')
                                    No {{ $tab === 'faculty' ? 'faculty members' : 'students' }} found.
                                    <a href="/add">Add one →</a>
                                @else
                                    No students found.
                                @endif
                            </p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
