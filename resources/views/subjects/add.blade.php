@extends('layouts.app')
@section('title', 'Add Subject')
@section('content')

<div class="row justify-content-center">
    <div class="col-md-6">

        <div class="d-flex align-items-center gap-3 mb-4">
            <a href="/subjects" class="btn btn-sm" style="background:#f1f5f9;color:var(--muted);border:1px solid var(--border);">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h1 class="page-title">Add New Subject</h1>
                <p class="page-subtitle mb-0">Create a new academic subject</p>
            </div>
        </div>

        <div class="card">
            <div class="card-body p-4">
                <form method="POST" action="/add_subject">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Subject Name</label>
                        <input type="text" name="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="e.g. Mathematics 101" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Day</label>
                        <select name="day" class="form-select @error('day') is-invalid @enderror" required>
                            <option value="">-- Select Day --</option>
                            @foreach (['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday'] as $day)
                                <option value="{{ $day }}" {{ old('day') === $day ? 'selected' : '' }}>{{ $day }}</option>
                            @endforeach
                        </select>
                        @error('day')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Time</label>
                        <input type="text" name="time"
                               class="form-control @error('time') is-invalid @enderror"
                               value="{{ old('time') }}"
                               placeholder="e.g. 07:30 AM - 09:00 AM" required>
                        @error('time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Room</label>
                        <input type="text" name="room"
                               class="form-control @error('room') is-invalid @enderror"
                               value="{{ old('room') }}"
                               placeholder="e.g. Room 101" required>
                        @error('room')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-circle me-2"></i>Save Subject
                        </button>
                        <a href="/subjects" class="btn" style="background:#f1f5f9;color:var(--muted);border:1px solid var(--border);">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
