@extends('layouts.app')
@section('title', 'Subjects')
@section('content')

@php
    $colors = ['accent-0','accent-1','accent-2','accent-3','accent-4','accent-5','accent-6','accent-7','accent-8','accent-9'];
@endphp

<div class="page-header d-flex justify-content-between align-items-start">
    <div>
        <h1 class="page-title">Subjects</h1>
        <p class="page-subtitle">All available academic subjects — {{ $subjects->count() }} total</p>
    </div>
    <a href="/add_subject" class="btn btn-primary d-flex align-items-center gap-2">
        <i class="bi bi-plus-circle-fill"></i> Add Subject
    </a>
</div>

@if ($subjects->isEmpty())
    <div class="card">
        <div class="card-body">
            <div class="empty-state py-5">
                <i class="bi bi-book"></i>
                <p class="fw-semibold mb-1">No subjects yet</p>
                <a href="/add_subject" class="btn btn-primary btn-sm mt-2">Add your first subject</a>
            </div>
        </div>
    </div>

@else
    <div class="row g-3">
        @foreach ($subjects as $i => $subject)
            @php $colorClass = $colors[$i % count($colors)]; @endphp

            <div class="col-sm-6 col-lg-4">
                <div class="subject-card">

                    {{-- Colored banner: day + name only, no icon --}}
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

                    {{-- Time & Room --}}
                    <div class="subject-meta">
                        <i class="bi bi-clock"></i>
                        <span>{{ $subject->time }}</span>
                    </div>
                    <div class="subject-meta">
                        <i class="bi bi-door-closed"></i>
                        <span>{{ $subject->room }}</span>
                    </div>

                    {{-- Separator --}}
                    <div style="border-top:1px solid #f1f5f9;margin:.85rem 0 .75rem;"></div>

                    {{-- Separate counts: faculty assigned | students enrolled --}}
                    <div class="d-flex gap-3 mb-2" style="font-size:.78rem;color:var(--muted);">
                        <span>
                            <i class="bi bi-person-badge me-1"></i>
                            <strong style="color:var(--text);">{{ $subject->faculty_count }}</strong>
                            faculty assigned
                        </span>
                        <span>
                            <i class="bi bi-mortarboard me-1"></i>
                            <strong style="color:var(--text);">{{ $subject->student_count }}</strong>
                            students enrolled
                        </span>
                    </div>

                    {{-- Footer: edit/delete buttons --}}
                    <div class="subject-card-footer" style="padding-top:.6rem;">
                        <span style="font-size:.75rem;color:var(--muted);">ID #{{ $subject->id }}</span>
                        <div class="d-flex gap-1">
                            <a href="/edit_subject/{{ $subject->id }}"
                               class="btn btn-sm btn-icon"
                               style="background:#fffbeb;color:#d97706;border:1px solid #fde68a;"
                               title="Edit">
                                <i class="bi bi-pencil" style="font-size:.75rem;"></i>
                            </a>
                            <a href="/delete_subject/{{ $subject->id }}"
                               class="btn btn-sm btn-icon"
                               style="background:#fef2f2;color:#dc2626;border:1px solid #fecaca;"
                               title="Delete">
                                <i class="bi bi-trash" style="font-size:.75rem;"></i>
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        @endforeach
    </div>
@endif

@endsection
