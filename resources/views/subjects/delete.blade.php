@extends('layouts.app')
@section('title', 'Delete Subject')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-5">

        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="/subjects" class="btn btn-sm" style="background:#f1f5f9;color:var(--muted);border:1px solid var(--border);">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h1 class="page-title">Delete Subject</h1>
        </div>

        <div class="card" style="border-color:#fecaca;">
            <div class="card-body p-4">

                <div class="text-center mb-4">
                    <div style="width:64px;height:64px;background:#fef2f2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto .75rem;">
                        <i class="bi bi-exclamation-triangle-fill text-danger fs-4"></i>
                    </div>
                    <h5 class="fw-bold mb-1">Delete this subject?</h5>
                    <p style="color:var(--muted);font-size:.875rem;">
                        This will remove the subject and all its assignments.
                    </p>
                </div>

                <div class="p-3 mb-4" style="background:#f8fafc;border-radius:10px;border:1px solid var(--border);">
                    <div class="fw-semibold mb-2">{{ $subject->name }}</div>
                    <div class="subject-meta"><i class="bi bi-calendar3"></i> {{ $subject->day }}</div>
                    <div class="subject-meta"><i class="bi bi-clock"></i> {{ $subject->time }}</div>
                    <div class="subject-meta"><i class="bi bi-door-closed"></i> {{ $subject->room }}</div>
                </div>

                <div class="d-flex gap-2">
                    <form method="POST" action="/delete_subject/{{ $subject->id }}" class="flex-fill">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-trash me-2"></i>Yes, Delete
                        </button>
                    </form>
                    <a href="/subjects" class="btn flex-fill text-center"
                       style="background:#f1f5f9;color:var(--muted);border:1px solid var(--border);">
                        Cancel
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
