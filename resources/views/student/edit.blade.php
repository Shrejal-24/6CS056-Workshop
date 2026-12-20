@extends('layouts.app')

@section('title', 'Edit Student')
@section('page-heading', 'Students')

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-ink">Edit Student</h2>
            <p class="mt-1 text-sm text-muted">Update the record for &ldquo;{{ $student->name }}&rdquo;.</p>
        </div>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" /></svg>
            Back to Students
        </a>
    </div>

    @include('partials.errors')

    <form action="{{ route('students.update', $student) }}" method="POST" class="card mx-auto w-full max-w-3xl p-6 sm:p-8">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
            <div>
                <label for="name" class="form-label">Name <span class="form-required" aria-hidden="true">*</span></label>
                <input type="text" id="name" name="name" class="form-input @error('name') is-invalid @enderror" value="{{ old('name', $student->name) }}" required placeholder="Student full name">
                @error('name')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="form-label">Email <span class="form-required" aria-hidden="true">*</span></label>
                <input type="email" id="email" name="email" class="form-input @error('email') is-invalid @enderror" value="{{ old('email', $student->email) }}" required placeholder="student@example.com">
                @error('email')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="form-label">Phone <span class="form-required" aria-hidden="true">*</span></label>
                <input type="tel" id="phone" name="phone" class="form-input @error('phone') is-invalid @enderror" value="{{ old('phone', $student->phone) }}" required placeholder="98XXXXXXXX">
                @error('phone')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="date_of_birth" class="form-label">Date of Birth</label>
                <input type="date" id="date_of_birth" name="date_of_birth" class="form-input @error('date_of_birth') is-invalid @enderror" value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}">
                @error('date_of_birth')
                    <p class="form-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-5">
            <label for="address" class="form-label">Address</label>
            <textarea id="address" name="address" rows="4" class="form-textarea @error('address') is-invalid @enderror" placeholder="Student address…">{{ old('address', $student->address) }}</textarea>
            @error('address')
                <p class="form-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-8 flex flex-wrap gap-3 border-t border-line pt-6">
            <button type="submit" class="btn btn-primary">Update Student</button>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection
