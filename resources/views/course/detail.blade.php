@extends('layouts.app')

@section('title', 'Course Details')
@section('page-heading', 'Courses')

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-ink">Course Details</h2>
            <p class="mt-1 text-sm text-muted">{{ $course->name }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary btn-sm">Edit Course</a>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary btn-sm">Back to Courses</a>
        </div>
    </div>

    <div class="card mx-auto w-full max-w-3xl rounded-lg border p-6 shadow-sm sm:p-8">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <p class="text-sm text-gray-500">ID</p>
                <p class="mt-1 font-medium text-gray-900">{{ $course->id }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Name</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $course->name }}</p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Description</p>
                <p class="mt-1 text-gray-900">{{ $course->description ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Duration</p>
                <p class="mt-1 font-medium tabular-nums text-gray-900">{{ $course->duration }} weeks</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Fee</p>
                <p class="mt-1 font-medium tabular-nums text-gray-900">{{ number_format($course->fee, 2) }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Difficulty</p>
                <p class="mt-1"><span class="badge {{ $course->difficulty === 'Easy' ? 'badge-success' : ($course->difficulty === 'Hard' ? 'badge-danger' : 'badge-warning') }}">{{ $course->difficulty }}</span></p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Active Status</p>
                <p class="mt-1"><span class="badge {{ $course->is_active ? 'badge-success' : 'badge-muted' }}"><span class="badge-dot"></span>{{ $course->is_active ? 'Active' : 'Inactive' }}</span></p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Created At</p>
                <p class="mt-1 text-gray-900">{{ $course->created_at?->format('Y-m-d H:i:s') ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Updated At</p>
                <p class="mt-1 text-gray-900">{{ $course->updated_at?->format('Y-m-d H:i:s') ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
@endsection
