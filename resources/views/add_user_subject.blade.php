@extends('layouts.app')
@section('title', 'Assign Subject')
@section('content')

@php $authUser = auth()->user(); @endphp

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="/user_subjects/{{ $user->id }}" class="btn btn-sm" style="background:#f1f5f9;color:var(--muted);border:1px solid var(--border);">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="page-title">Assign Subject</h1>
                <p class="page-subtitle mb-0">To: <strong>{{ $user->name }}</strong></p>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body p-3 d-flex align-items-center gap-3">
                <span class="avatar" style="background:#ede9fe;color:#5b21b6;width:42px;height:42px;font-size:.95rem;">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </span>
                <div>
                    <div class="fw-semibold">{{ $user->name }}</div>
                    <div style="font-size:.8rem;color:var(--muted);">{{ $user->email }}</div>
                </div>
                <span class="role-badge role-{{ $user->role }} ms-auto">{{ ucfirst($user->role) }}</span>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4">

                @if ($availableSubjects->isEmpty())
                    <div class="empty-state py-4">
                        <i class="bi bi-check-circle-fill text-success" style="opacity:1;color:var(--success) !important;"></i>
                        <p class="fw-semibold mb-1">All subjects assigned!</p>
                        <p style="font-size:.875rem;color:var(--muted);">{{ $user->name }} already has all available subjects.</p>
                        <a href="/user_subjects/{{ $user->id }}" class="btn btn-sm btn-primary mt-2">
                            ← Back to Subjects
                        </a>
                    </div>
                @else
                    @if ($authUser->role === 'faculty')
                        <div class="alert" style="background:#eff6ff;color:#1e40af;font-size:.82rem;border-radius:8px;padding:.65rem 1rem;margin-bottom:1rem;">
                            <i class="bi bi-info-circle me-2"></i>
                            You can only assign subjects from your own enrolled subjects.
                        </div>
                    @endif

                    <form method="POST" action="/add_user_subject/{{ $user->id }}">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label">Select Subject</label>
                            <select name="subject_id"
                                    class="form-select @error('subject_id') is-invalid @enderror"
                                    required>
                                <option value="">— Choose a subject —</option>
                                @foreach ($availableSubjects as $subject)
                                    <option value="{{ $subject->id }}">
                                        {{ $subject->name }} — {{ $subject->day }}, {{ $subject->time }} ({{ $subject->room }})
                                    </option>
                                @endforeach
                            </select>
                            @error('subject_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div style="font-size:.78rem;color:var(--muted);margin-top:.4rem;">
                                {{ $availableSubjects->count() }} {{ Str::plural('subject', $availableSubjects->count()) }} available
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-check-circle me-2"></i>Assign Subject
                            </button>
                            <a href="/user_subjects/{{ $user->id }}" class="btn"
                               style="background:#f1f5f9;color:var(--muted);border:1px solid var(--border);">
                                Cancel
                            </a>
                        </div>
                    </form>
                @endif

            </div>
        </div>

    </div>
</div>
@endsection
