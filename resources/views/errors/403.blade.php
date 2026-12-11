@extends('layouts.app')

@section('title', '403 - Forbidden')

@section('content')
    <h2>403 &mdash; Forbidden</h2>

    <p>You are not allowed to access this resource.</p>

    @auth
        <p>
            <a href="{{ route('courses.index') }}">Back to Courses</a> |
            <a href="{{ route('students.index') }}">Back to Students</a>
        </p>
    @else
        <p>
            <a href="{{ route('login') }}">Login</a>
        </p>
    @endauth
@endsection
