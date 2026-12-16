@extends('layouts.app')

@section('title', 'Student Details')
@section('page-heading', 'Students')

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-ink">Student Details</h2>
            <p class="mt-1 text-sm text-muted">{{ $student->name }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('students.edit', $student) }}" class="btn btn-primary btn-sm">Edit Student</a>
            <a href="{{ route('students.index') }}" class="btn btn-secondary btn-sm">Back to Students</a>
        </div>
    </div>

    <div class="card overflow-hidden">
        <div class="table-scroll">
            <table class="data-table !min-w-0">
                <tbody>
                    <tr>
                        <th scope="row" class="!w-48">ID</th>
                        <td class="cell-muted">{{ $student->id }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Name</th>
                        <td class="cell-strong">{{ $student->name }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Email</th>
                        <td class="cell-muted">{{ $student->email }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Phone</th>
                        <td class="cell-muted">{{ $student->phone }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Address</th>
                        <td class="cell-muted">{{ $student->address ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Date of Birth</th>
                        <td class="cell-muted">{{ $student->date_of_birth ? $student->date_of_birth->format('d M Y') : 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th scope="row">Age</th>
                        <td class="cell-muted">{{ $student->age ?? 'Not available' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
