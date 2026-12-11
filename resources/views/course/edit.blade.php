@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <h2>Edit Course</h2>

    <p>
        <a href="{{ route('courses.index') }}">Back to Courses</a>
    </p>

    @include('partials.errors')

    <form action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')

        <p>
            <label for="name">Course Name</label><br>
            <input type="text" id="name" name="name" value="{{ old('name', $course->name) }}" required>
        </p>

        <p>
            <label for="description">Description</label><br>
            <textarea id="description" name="description" rows="4" cols="40">{{ old('description', $course->description) }}</textarea>
        </p>

        <p>
            <label for="duration">Duration (weeks)</label><br>
            <input type="number" id="duration" name="duration" value="{{ old('duration', $course->duration) }}" min="1" required>
        </p>

        <p>
            <label for="fee">Fee</label><br>
            <input type="number" id="fee" name="fee" value="{{ old('fee', $course->fee) }}" min="0" step="0.01" required>
        </p>

        <p>
            <label for="difficulty">Difficulty</label><br>
            <select id="difficulty" name="difficulty" required>
                <option value="">-- Select difficulty --</option>
                @foreach (['Easy', 'Medium', 'Hard'] as $level)
                    <option value="{{ $level }}" {{ old('difficulty', $course->difficulty ?? '') === $level ? 'selected' : '' }}>
                        {{ $level }}
                    </option>
                @endforeach
            </select>
        </p>

        <p>
            <label for="is_active">Active Status</label><br>
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $course->is_active ?? true) ? 'checked' : '' }}>
            <label for="is_active">Active</label>
        </p>

        <button type="submit">Update Course</button>
    </form>
@endsection
