@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h2>Register</h2>

    @include('partials.errors')

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <p>
            <label for="name">Name</label><br>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>
        </p>

        <p>
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </p>

        <p>
            <label for="password">Password</label><br>
            <input type="password" id="password" name="password" required>
        </p>

        <p>
            <label for="password_confirmation">Confirm Password</label><br>
            <input type="password" id="password_confirmation" name="password_confirmation" required>
        </p>

        <button type="submit">Register</button>
    </form>

    <p>
        Already have an account? <a href="{{ route('login') }}">Login</a>
    </p>
@endsection
