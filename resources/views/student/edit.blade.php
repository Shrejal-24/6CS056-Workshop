@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <h2>Edit Student</h2>

    <p>
        <a href="{{ route('students.index') }}">Back to Students</a>
    </p>

    @include('partials.errors')

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')

        <p>
            <label for="name">Name</label><br>
            <input type="text" id="name" name="name" value="{{ old('name', $student->name) }}" required>
        </p>

        <p>
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" value="{{ old('email', $student->email) }}" required>
        </p>

        <p>
            <label for="phone">Phone</label><br>
            <input type="tel" id="phone" name="phone" value="{{ old('phone', $student->phone) }}" required>
        </p>

        <p>
            <label for="address">Address</label><br>
            <textarea id="address" name="address" rows="4" cols="40">{{ old('address', $student->address) }}</textarea>
        </p>

        <p>
            <label for="date_of_birth">Date of Birth</label><br>
            <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}">
        </p>

        <button type="submit">Update Student</button>
    </form>
@endsection
