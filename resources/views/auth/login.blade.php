@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <h2>Login</h2>

    @include('partials.errors')

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <p>
            <label for="email">Email</label><br>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
        </p>

        <p>
            <label for="password">Password</label><br>
            <input type="password" id="password" name="password" required>
        </p>

        <p>
            <label>
                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                Remember me
            </label>
        </p>

        <button type="submit">Login</button>
    </form>

    <p>
        Don't have an account? <a href="{{ route('register') }}">Register</a>
    </p>
@endsection
