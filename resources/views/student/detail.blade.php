@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <h2>Student Details</h2>

    <p>
        <a href="{{ route('students.edit', $student) }}">Edit Student</a> |
        <a href="{{ route('students.index') }}">Back to Students</a>
    </p>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <td>{{ $student->id }}</td>
        </tr>
        <tr>
            <th>Name</th>
            <td>{{ $student->name }}</td>
        </tr>
        <tr>
            <th>Email</th>
            <td>{{ $student->email }}</td>
        </tr>
        <tr>
            <th>Phone</th>
            <td>{{ $student->phone }}</td>
        </tr>
        <tr>
            <th>Address</th>
            <td>{{ $student->address ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Date of Birth</th>
            <td>{{ $student->date_of_birth ? $student->date_of_birth->format('d M Y') : 'N/A' }}</td>
        </tr>
        <tr>
            <th>Age</th>
            <td>{{ $student->age ?? 'Not available' }}</td>
        </tr>
    </table>
@endsection
