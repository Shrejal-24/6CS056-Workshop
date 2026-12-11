<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
</head>
<body>
    <h1>Edit Course</h1>

    <p>
        <a href="{{ route('courses.index') }}">Back to Courses</a>
    </p>

    <form action="{{ route('courses.update', $course->id) }}" method="POST">
        @csrf
        @method('PUT')

        <p>
            <label for="name">Course Name</label><br>
            <input type="text" id="name" name="name" value="{{ old('name', $course->name) }}" required>
            @error('name')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="description">Description</label><br>
            <textarea id="description" name="description" rows="4" cols="40">{{ old('description', $course->description) }}</textarea>
            @error('description')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="duration">Duration (weeks)</label><br>
            <input type="number" id="duration" name="duration" value="{{ old('duration', $course->duration) }}" min="1" required>
            @error('duration')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="fee">Fee</label><br>
            <input type="number" id="fee" name="fee" value="{{ old('fee', $course->fee) }}" min="0" step="0.01" required>
            @error('fee')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="difficulty">Difficulty</label><br>
            <select id="difficulty" name="difficulty" required>
                <option value="">-- Select difficulty --</option>
                <option value="Easy" {{ old('difficulty', $course->difficulty) === 'Easy' ? 'selected' : '' }}>Easy</option>
                <option value="Medium" {{ old('difficulty', $course->difficulty) === 'Medium' ? 'selected' : '' }}>Medium</option>
                <option value="Hard" {{ old('difficulty', $course->difficulty) === 'Hard' ? 'selected' : '' }}>Hard</option>
            </select>
            @error('difficulty')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="is_active">Active Status</label><br>
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $course->is_active) ? 'checked' : '' }}>
            <label for="is_active">Active</label>
            @error('is_active')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <button type="submit">Update Course</button>
    </form>
</body>
</html>
