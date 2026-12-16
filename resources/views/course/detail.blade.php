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

    <div class="card overflow-hidden">
        <div class="table-scroll">
            <table class="data-table !min-w-0">
                <tbody>
                    <tr>
                        <th scope="row" class="!w-48">ID</th>
                        <td class="cell-muted">{{ $course->id }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Name</th>
                        <td class="cell-strong">{{ $course->name }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Description</th>
                        <td class="cell-muted">{{ $course->description ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Duration</th>
                        <td class="cell-number">{{ $course->duration }} weeks</td>
                    </tr>
                    <tr>
                        <th scope="row">Fee</th>
                        <td class="cell-number">{{ number_format($course->fee, 2) }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Difficulty</th>
                        <td><span class="badge {{ $course->difficulty === 'Easy' ? 'badge-success' : ($course->difficulty === 'Hard' ? 'badge-danger' : 'badge-warning') }}">{{ $course->difficulty }}</span></td>
                    </tr>
                    <tr>
                        <th scope="row">Active Status</th>
                        <td><span class="badge {{ $course->is_active ? 'badge-success' : 'badge-muted' }}"><span class="badge-dot"></span>{{ $course->is_active ? 'Active' : 'Inactive' }}</span></td>
                    </tr>
                    <tr>
                        <th scope="row">Created At</th>
                        <td class="cell-muted">{{ $course->created_at?->format('Y-m-d H:i:s') ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Updated At</th>
                        <td class="cell-muted">{{ $course->updated_at?->format('Y-m-d H:i:s') ?? 'N/A' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
