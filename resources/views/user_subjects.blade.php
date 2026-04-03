@extends('layouts.app')
@section('title', $user->name . ' — Subjects')
@section('content')

@php
    $authUser = auth()->user();
    $colors   = ['accent-0','accent-1','accent-2','accent-3','accent-4','accent-5','accent-6','accent-7','accent-8','accent-9'];
    $icons    = ['bi-calculator','bi-globe','bi-flask','bi-book','bi-laptop','bi-music-note','bi-brush','bi-graph-up','bi-translate','bi-cpu'];

    // Label changes based on viewer role
    // Admin views faculty → "Assigned Subjects"
    // Faculty views student → "Enrolled Subjects"
    $label = ($authUser->role === 'admin') ? 'Assigned Subjects' : 'Enrolled Subjects';
    $countLabel = ($authUser->role === 'admin') ? 'assigned' : 'enrolled';
@endphp

{{-- ── Page Header ── --}}
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="/home{{ $authUser->role === 'admin' ? '?tab=' . $user->role : '' }}"
       class="btn btn-sm" style="background:#f1f5f9;color:var(--muted);border:1px solid var(--border);">
        <i class="bi bi-arrow-left"></i>
    </a>
    <span class="avatar" style="background:#ede9fe;color:#5b21b6;width:46px;height:46px;font-size:1.05rem;flex-shrink:0;">
        {{ strtoupper(substr($user->name, 0, 1)) }}
    </span>
    <div class="flex-grow-1">
        <h1 class="page-title">{{ $user->name }}</h1>
        <div class="d-flex align-items-center gap-2 mt-1">
            <span class="role-badge role-{{ $user->role }}">{{ ucfirst($user->role) }}</span>
            <span style="color:var(--muted);font-size:.8rem;">{{ $user->email }}</span>
        </div>
    </div>

    {{-- Assign button --}}
    @if (
        ($authUser->role === 'admin'   && $user->role === 'faculty') ||
        ($authUser->role === 'faculty' && $user->role === 'student')
    )
        <a href="/add_user_subject/{{ $user->id }}" class="btn btn-primary d-flex align-items-center gap-2">
            <i class="bi bi-plus-circle"></i>
            {{ $authUser->role === 'admin' ? 'Assign Subject' : 'Assign Subject' }}
        </a>
    @endif
</div>

{{-- ── Section title + count ── --}}
<div class="d-flex align-items-center justify-content-between mb-3">
    <h6 class="fw-semibold mb-0" style="color:var(--muted);font-size:.8rem;text-transform:uppercase;letter-spacing:.06em;">
        {{ $label }}
    </h6>
    <span class="badge px-3 py-2"
          style="background:#ede9fe;color:#5b21b6;font-size:.75rem;border-radius:20px;">
        {{ $assignedSubjects->count() }} {{ $countLabel }}
    </span>
</div>

{{-- ── Empty state ── --}}
@if ($assignedSubjects->isEmpty())
    <div class="card">
        <div class="card-body">
            <div class="empty-state py-5">
                <i class="bi bi-journal-x"></i>
                <p class="fw-semibold mb-1">No subjects yet</p>
                <p style="font-size:.875rem;color:var(--muted);">
                    @if ($authUser->role === 'admin')
                        No subjects have been assigned to this faculty member.
                    @else
                        No subjects have been assigned to this student.
                    @endif
                </p>
                @if (
                    ($authUser->role === 'admin'   && $user->role === 'faculty') ||
                    ($authUser->role === 'faculty' && $user->role === 'student')
                )
                    <a href="/add_user_subject/{{ $user->id }}" class="btn btn-primary btn-sm mt-2">
                        Assign a subject →
                    </a>
                @endif
            </div>
        </div>
    </div>

{{-- ── Google Classroom-style grid ── --}}
@else
    <div class="row g-3">
        @foreach ($assignedSubjects as $i => $subject)
            @php
                $colorClass = $colors[$i % count($colors)];
                $iconClass  = $icons[$i % count($icons)];

                $canRemove = $authUser->role === 'admin' ||
                    ($authUser->role === 'faculty' &&
                     $authUser->subjects()->where('subjects.id', $subject->id)->exists());
            @endphp

            <div class="col-sm-6 col-lg-4">
                <div class="subject-card">

                    {{-- Colored top banner (like Google Classroom) --}}
                    <div class="subject-card-banner {{ $colorClass }}"
                         style="margin:-1.25rem -1.25rem 1rem -1.25rem;padding:1rem 1.25rem;border-radius:11px 11px 0 0;display:flex;align-items:center;justify-content:space-between;">
                        <div>
                            <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;opacity:.7;margin-bottom:.2rem;">
                                {{ $subject->day }}
                            </div>
                            <h6 style="font-weight:700;font-size:.95rem;margin:0;line-height:1.3;">
                                {{ $subject->name }}
                            </h6>
                        </div>
                        <i class="bi {{ $iconClass }}" style="font-size:1.4rem;opacity:.5;"></i>
                    </div>

                    {{-- Details --}}
                    <div class="subject-meta">
                        <i class="bi bi-clock"></i>
                        <span>{{ $subject->time }}</span>
                    </div>
                    <div class="subject-meta">
                        <i class="bi bi-door-closed"></i>
                        <span>{{ $subject->room }}</span>
                    </div>

                    {{-- Footer --}}
                    <div class="subject-card-footer">
                        <span style="font-size:.75rem;color:var(--muted);">
                            ID #{{ $subject->id }}
                        </span>

                        @if ($canRemove)
                            <form method="POST"
                                  action="/remove_user_subject/{{ $user->id }}/{{ $subject->id }}"
                                  onsubmit="return confirm('Remove {{ addslashes($subject->name) }} from {{ addslashes($user->name) }}?')">
                                @csrf
                                <button type="submit"
                                        class="btn btn-sm d-flex align-items-center gap-1"
                                        style="background:#fef2f2;color:#dc2626;border:1px solid #fecaca;font-size:.75rem;padding:.25rem .6rem;"
                                        title="Remove">
                                    <i class="bi bi-x-lg" style="font-size:.7rem;"></i> Remove
                                </button>
                            </form>
                        @endif
                    </div>

                </div>
            </div>
        @endforeach
    </div>
@endif

@endsection
