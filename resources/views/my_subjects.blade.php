@extends('layouts.app')
@section('title', 'My Subjects')
@section('content')

@php
    $authUser = auth()->user();

    // Faculty = "Assigned", Student = "Enrolled"
    $isAssigned  = $authUser->role === 'faculty';
    $badgeLabel  = $isAssigned ? 'Assigned' : 'Enrolled';
    $countLabel  = $isAssigned ? 'Subjects Assigned' : 'Subjects Enrolled';

    $colors = [
        'accent-0','accent-1','accent-2','accent-3','accent-4',
        'accent-5','accent-6','accent-7','accent-8','accent-9'
    ];
@endphp

<div class="page-header d-flex justify-content-between align-items-start">
    <div>
        <h1 class="page-title">My Subjects</h1>
        <p class="page-subtitle d-flex align-items-center gap-2">
            {{ $authUser->name }}
            <span style="color:var(--border);">·</span>
            <span class="role-badge role-{{ $authUser->role }}">{{ ucfirst($authUser->role) }}</span>
        </p>
    </div>
    @if ($subjects->isNotEmpty())
        <span class="badge px-3 py-2"
              style="background:#ede9fe;color:#5b21b6;font-size:.8rem;border-radius:20px;">
            {{ $subjects->count() }} {{ $countLabel }}
        </span>
    @endif
</div>

@if ($subjects->isEmpty())
    <div class="card">
        <div class="card-body">
            <div class="empty-state py-5">
                <i class="bi bi-journal-x"></i>
                <p class="fw-semibold mb-1">No subjects yet</p>
                <p style="font-size:.875rem;color:var(--muted);">
                    @if ($isAssigned)
                        No subjects have been assigned to you by the admin yet.
                    @else
                        Your instructor hasn't assigned any subjects to you yet.
                    @endif
                </p>
            </div>
        </div>
    </div>

@else
    <div class="row g-3">
        @foreach ($subjects as $i => $subject)
            @php $colorClass = $colors[$i % count($colors)]; @endphp

            <div class="col-sm-6 col-lg-4">
                <div class="subject-card">

                    {{-- Colored banner: day + name. No floating icon. --}}
                    <div class="{{ $colorClass }}"
                         style="margin:-1.25rem -1.25rem 1rem -1.25rem;
                                padding:1rem 1.25rem;
                                border-radius:11px 11px 0 0;">
                        <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;
                                    letter-spacing:.06em;opacity:.7;margin-bottom:.25rem;">
                            {{ $subject->day }}
                        </div>
                        <h6 style="font-weight:700;font-size:.95rem;margin:0;line-height:1.3;">
                            {{ $subject->name }}
                        </h6>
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
                        {{-- Faculty = "Assigned" badge, Student = "Enrolled" badge --}}
                        <span class="badge {{ $colorClass }}" style="font-size:.72rem;padding:.3rem .7rem;">
                            {{ $badgeLabel }}
                        </span>
                    </div>

                </div>
            </div>
        @endforeach
    </div>
@endif

@endsection
