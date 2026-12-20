@extends('layouts.app')

@section('title', 'Edit Course')
@section('page-heading', 'Courses')

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-ink">Edit Course</h2>
            <p class="mt-1 text-sm text-muted">Update the details for &ldquo;{{ $course->name }}&rdquo;.</p>
        </div>
        <a href="{{ route('courses.index') }}" class="btn btn-secondary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
            Back to Courses
        </a>
    </div>

    @include('partials.errors')

    <form action="{{ route('courses.update', $course) }}" method="POST" class="card mx-auto w-full max-w-3xl p-6 sm:p-8">
        @csrf
        @method('PUT')

        <div class="mb-5">
            <label for="name" class="form-label">Course Name <span class="form-required" aria-hidden="true">*</span></label>
            <input type="text" id="name" name="name" class="form-input @error('name') is-invalid @enderror" value="{{ old('name', $course->name) }}" required placeholder="e.g. Laravel Fundamentals">
            @error('name')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-5">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="4" class="form-textarea @error('description') is-invalid @enderror" placeholder="Short description of what the course covers…">{{ old('description', $course->description) }}</textarea>
            @error('description')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="duration" class="form-label">Duration (weeks) <span class="form-required" aria-hidden="true">*</span></label>
                <input type="number" id="duration" name="duration" class="form-input @error('duration') is-invalid @enderror" value="{{ old('duration', $course->duration) }}" min="1" required placeholder="8">
                @error('duration')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="fee" class="form-label">Fee <span class="form-required" aria-hidden="true">*</span></label>
                <input type="number" id="fee" name="fee" class="form-input @error('fee') is-invalid @enderror" value="{{ old('fee', $course->fee) }}" min="0" step="0.01" required placeholder="199.99">
                @error('fee')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-5">
            <label for="difficulty" class="form-label">Difficulty <span class="form-required" aria-hidden="true">*</span></label>
            <div class="relative">
                <select id="difficulty" name="difficulty" class="form-select @error('difficulty') is-invalid @enderror" required>
                    <option value="">-- Select difficulty --</option>
                    @foreach (['Easy', 'Medium', 'Hard'] as $level)
                        <option value="{{ $level }}" {{ old('difficulty', $course->difficulty ?? '') === $level ? 'selected' : '' }}>
                            {{ $level }}
                        </option>
                    @endforeach
                </select>
                <svg class="pointer-events-none absolute right-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" /></svg>
            </div>
            @error('difficulty')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-6">
            <span class="form-label">Active Status</span>
            <input type="hidden" name="is_active" value="0">
            <label for="is_active" class="flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                <input type="checkbox" id="is_active" name="is_active" value="1" class="h-4 w-4 rounded border-line accent-brand-600" {{ old('is_active', $course->is_active ?? true) ? 'checked' : '' }}>
                Active
            </label>
            @error('is_active')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-8 flex flex-wrap gap-3 border-t border-line pt-6">
            <button type="submit" class="btn btn-primary">Update Course</button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection
