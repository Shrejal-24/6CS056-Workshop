@extends('layouts.app')

@section('title', 'Login')

@section('content')
    <div class="mx-auto w-full max-w-md">
        <div class="card p-6 sm:p-8">
            <div class="mb-6 text-center">
                <span class="brand-mark mx-auto" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342" /></svg>
                </span>
                <h2 class="mt-4 text-2xl font-bold tracking-tight text-ink">Login</h2>
                <p class="mt-1 text-sm text-muted">Sign in to the Training Institute system.</p>
            </div>

            @include('partials.errors')

            <form action="{{ route('login.store') }}" method="POST" novalidate>
                @csrf

                <div class="mb-4">
                    <label for="email" class="form-label">Email <span class="form-required" aria-hidden="true">*</span></label>
                    <input type="email" id="email" name="email" class="form-input @error('email') is-invalid @enderror" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="you@example.com">
                    @error('email')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label">Password <span class="form-required" aria-hidden="true">*</span></label>
                    <input type="password" id="password" name="password" class="form-input @error('password') is-invalid @enderror" required autocomplete="current-password" placeholder="Enter your password">
                    @error('password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <label class="mb-5 flex cursor-pointer items-center gap-2.5 text-sm text-slate-600">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-line accent-brand-600" {{ old('remember') ? 'checked' : '' }}>
                    Remember me
                </label>

                <button type="submit" class="btn btn-primary w-full">Login</button>
            </form>

            <p class="mt-6 text-center text-sm text-muted">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:underline">Register</a>
            </p>
        </div>
    </div>
@endsection
