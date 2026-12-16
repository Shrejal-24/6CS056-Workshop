@extends('layouts.app')

@section('title', '403 - Forbidden')
@section('page-heading', 'Forbidden')

@section('content')
    <div class="mx-auto w-full max-w-lg">
        <div class="card p-8 text-center sm:p-10">
            <span class="table-state-icon mx-auto !bg-red-50 !text-red-500" aria-hidden="true">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
            </span>
            <h2 class="mt-4 text-2xl font-bold text-ink">403 &mdash; Forbidden</h2>
            <p class="mt-2 text-sm text-muted">You are not allowed to access this resource.</p>

            <div class="mt-6 flex flex-wrap justify-center gap-3">
                @auth
                    <a href="{{ route('courses.index') }}" class="btn btn-primary">Back to Courses</a>
                    <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to Students</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                @endauth
            </div>
        </div>
    </div>
@endsection
