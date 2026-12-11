<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Details</title>
</head>
<body>
    <h1>Course Details</h1>

    <p>
        <a href="{{ route('courses.edit', $course->id) }}">Edit Course</a> |
        <a href="{{ route('courses.index') }}">Back to Courses</a>
    </p>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <td>{{ $course->id }}</td>
        </tr>
        <tr>
            <th>Name</th>
            <td>{{ $course->name }}</td>
        </tr>
        <tr>
            <th>Description</th>
            <td>{{ $course->description ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Duration</th>
            <td>{{ $course->duration }} weeks</td>
        </tr>
        <tr>
            <th>Fee</th>
            <td>{{ number_format($course->fee, 2) }}</td>
        </tr>
        <tr>
            <th>Difficulty</th>
            <td>{{ $course->difficulty }}</td>
        </tr>
        <tr>
            <th>Active Status</th>
            <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
        </tr>
        <tr>
            <th>Created At</th>
            <td>{{ $course->created_at?->format('Y-m-d H:i:s') ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Updated At</th>
            <td>{{ $course->updated_at?->format('Y-m-d H:i:s') ?? 'N/A' }}</td>
        </tr>
    </table>
</body>
</html>
