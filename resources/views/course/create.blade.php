<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Course</title>
</head>
<body>
    <h1>Create Course</h1>

    <p>
        <a href="{{ route('courses.index') }}">Back to Courses</a>
    </p>

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <p>
            <label for="name">Course Name</label><br>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="description">Description</label><br>
            <textarea id="description" name="description" rows="4" cols="40">{{ old('description') }}</textarea>
            @error('description')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="duration">Duration (weeks)</label><br>
            <input type="number" id="duration" name="duration" value="{{ old('duration') }}" min="1" required>
            @error('duration')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="fee">Fee</label><br>
            <input type="number" id="fee" name="fee" value="{{ old('fee') }}" min="0" step="0.01" required>
            @error('fee')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="difficulty">Difficulty</label><br>
            <select id="difficulty" name="difficulty" required>
                <option value="">-- Select difficulty --</option>
                <option value="Easy" {{ old('difficulty') === 'Easy' ? 'selected' : '' }}>Easy</option>
                <option value="Medium" {{ old('difficulty') === 'Medium' ? 'selected' : '' }}>Medium</option>
                <option value="Hard" {{ old('difficulty') === 'Hard' ? 'selected' : '' }}>Hard</option>
            </select>
            @error('difficulty')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="is_active">Active Status</label><br>
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
            <label for="is_active">Active</label>
            @error('is_active')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <button type="submit">Create Course</button>
    </form>
</body>
</html>
