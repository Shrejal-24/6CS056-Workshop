@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard')

@section('content')
    <div class="mb-6">
        <h2 class="text-2xl font-bold tracking-tight text-ink">Dashboard</h2>
        <p class="mt-1 text-sm text-muted">Welcome back, {{ auth()->user()->name }}. Here is an overview of the institute.</p>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 xl:grid-cols-3">
        <a href="{{ route('students.index') }}" class="stat-card group transition hover:-translate-y-0.5 hover:shadow-float">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-muted">Total Students</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-ink">{{ number_format($totalStudents) }}</p>
                    <p class="mt-2 text-xs font-medium text-brand-600 group-hover:underline">View students &rarr;</p>
                </div>
                <span class="stat-icon stat-icon-brand">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
                </span>
            </div>
        </a>

        <a href="{{ route('courses.index') }}" class="stat-card group transition hover:-translate-y-0.5 hover:shadow-float">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-muted">Total Courses</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-ink">{{ number_format($totalCourses) }}</p>
                    <p class="mt-2 text-xs font-medium text-brand-600 group-hover:underline">View courses &rarr;</p>
                </div>
                <span class="stat-icon stat-icon-indigo">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3-.512v14.25A8.989 8.989 0 0 0 18 18a8.966 8.966 0 0 0-6-2.292m0-14.25v14.25" /></svg>
                </span>
            </div>
        </a>

        <a href="{{ route('courses.index') }}" class="stat-card group transition hover:-translate-y-0.5 hover:shadow-float sm:col-span-2 xl:col-span-1">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <p class="text-sm font-medium text-muted">Active Courses</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-ink">{{ number_format($activeCourses) }}</p>
                    <p class="mt-2 text-xs font-medium text-brand-600 group-hover:underline">Manage courses &rarr;</p>
                </div>
                <span class="stat-icon stat-icon-emerald">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                </span>
            </div>
        </a>
    </div>

    <div class="card mt-5">
        <div class="card-header">
            <div>
                <h3 class="card-title">Quick actions</h3>
                <p class="card-subtitle">Common tasks in the Training Institute system.</p>
            </div>
        </div>
        <div class="flex flex-wrap gap-3 px-5 py-5 sm:px-6">
            <a href="{{ route('students.create') }}" class="btn btn-primary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Create Student
            </a>
            <a href="{{ route('courses.create') }}" class="btn btn-secondary">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Create Course
            </a>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Browse Students</a>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Browse Courses</a>
        </div>
    </div>
@endsection
