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

    <div class="card mx-auto w-full max-w-3xl rounded-lg border p-6 shadow-sm sm:p-8">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div>
                <p class="text-sm text-gray-500">ID</p>
                <p class="mt-1 font-medium text-gray-900">{{ $student->id }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Name</p>
                <p class="mt-1 font-semibold text-gray-900">{{ $student->name }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Email</p>
                <p class="mt-1 text-gray-900">{{ $student->email }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Phone</p>
                <p class="mt-1 text-gray-900">{{ $student->phone }}</p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-gray-500">Address</p>
                <p class="mt-1 text-gray-900">{{ $student->address ?? 'N/A' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Date of Birth</p>
                <p class="mt-1 text-gray-900">{{ $student->date_of_birth ? $student->date_of_birth->format('d M Y') : 'N/A' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500">Age</p>
                <p class="mt-1 text-gray-900">{{ $student->age ?? 'Not available' }}</p>
            </div>
        </div>
    </div>
@endsection
