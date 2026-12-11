<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
</head>
<body>
    <h1>Edit Student</h1>

    <p>
        <a href="{{ route('students.index') }}">Back to Students</a>
    </p>

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <p>
            <label for="name">Name</label><br>
            <input type="text" id="name" name="name" value="{{ old('name', $student->name) }}" required>
            @error('name')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" value="{{ old('email', $student->email) }}" required>
            @error('email')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="phone">Phone</label><br>
            <input type="tel" id="phone" name="phone" value="{{ old('phone', $student->phone) }}" required>
            @error('phone')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="address">Address</label><br>
            <textarea id="address" name="address" rows="4" cols="40">{{ old('address', $student->address) }}</textarea>
            @error('address')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <p>
            <label for="date_of_birth">Date of Birth</label><br>
            <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth ? $student->date_of_birth->format('Y-m-d') : '') }}">
            @error('date_of_birth')
                <br><span style="color: red;">{{ $message }}</span>
            @enderror
        </p>

        <button type="submit">Update Student</button>
    </form>
</body>
</html>
