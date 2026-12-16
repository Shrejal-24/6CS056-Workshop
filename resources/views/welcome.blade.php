@extends('layouts.app')

@section('title', 'Training Institute')

@section('content')
    <section class="relative overflow-hidden rounded-[1.5rem] bg-navy-900 px-6 py-12 text-white shadow-float sm:px-10 lg:px-14 lg:py-16">
        <div class="hero-grid pointer-events-none absolute inset-0 opacity-40" aria-hidden="true"></div>
        <div class="relative grid items-center gap-10 lg:grid-cols-2">
            <div>
                <span class="badge !bg-white/10 !text-brand-100 ring-white/15">Training Institute Management System</span>
                <h2 class="mt-5 text-3xl font-bold leading-tight tracking-tight sm:text-4xl lg:text-[2.75rem]">Manage courses and students in one clean workspace.</h2>
                <p class="mt-4 max-w-xl text-base leading-7 text-slate-300">
                    A focused dashboard for course search, student records and secure administration — built with Laravel, Blade and the Fetch API.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">Go to Dashboard</a>
                        <a href="{{ route('courses.index') }}" class="btn border border-white/15 bg-white/5 text-white hover:bg-white/10">Browse Courses</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                        <a href="{{ route('register') }}" class="btn border border-white/15 bg-white/5 text-white hover:bg-white/10">Create an account</a>
                    @endauth
                </div>
            </div>

            <div class="landing-preview" aria-hidden="true">
                <div class="landing-preview-bar">
                    <span class="landing-preview-dot bg-red-400"></span>
                    <span class="landing-preview-dot bg-amber-400"></span>
                    <span class="landing-preview-dot bg-emerald-400"></span>
                    <span class="ml-3 text-xs font-medium text-slate-400">Training Institute &middot; Dashboard preview</span>
                </div>
                <div class="space-y-2.5 text-slate-700">
                    <div class="landing-preview-row">
                        <span class="flex items-center gap-2.5 text-sm font-medium">
                            <span class="stat-icon stat-icon-brand !h-8 !w-8"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Z" /></svg></span>
                            Students
                        </span>
                        <span class="text-xs font-semibold text-brand-600">Search &amp; paginate</span>
                    </div>
                    <div class="landing-preview-row">
                        <span class="flex items-center gap-2.5 text-sm font-medium">
                            <span class="stat-icon stat-icon-indigo !h-8 !w-8"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3-.512v14.25A8.989 8.989 0 0 0 18 18a8.966 8.966 0 0 0-6-2.292m0-14.25v14.25" /></svg></span>
                            Courses
                        </span>
                        <span class="text-xs font-semibold text-brand-600">Live search</span>
                    </div>
                    <div class="landing-preview-row">
                        <span class="flex items-center gap-2.5 text-sm font-medium">
                            <span class="stat-icon stat-icon-emerald !h-8 !w-8"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg></span>
                            Secure access
                        </span>
                        <span class="text-xs font-semibold text-emerald-600">Roles &amp; ownership</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-3">
        <div class="welcome-card">
            <span class="stat-icon stat-icon-brand"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg></span>
            <h3 class="mt-4 text-base font-semibold text-ink">Fast, debounced search</h3>
            <p class="mt-1.5 text-sm leading-6 text-muted">Course and student search use the Fetch API with 300&nbsp;ms debouncing and AbortController cancellation.</p>
        </div>
        <div class="welcome-card">
            <span class="stat-icon stat-icon-indigo"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg></span>
            <h3 class="mt-4 text-base font-semibold text-ink">Server-side pagination</h3>
            <p class="mt-1.5 text-sm leading-6 text-muted">Student records load ten at a time from the server, with filtered page counts and sequential numbering.</p>
        </div>
        <div class="welcome-card">
            <span class="stat-icon stat-icon-emerald"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" /></svg></span>
            <h3 class="mt-4 text-base font-semibold text-ink">Role-aware access</h3>
            <p class="mt-1.5 text-sm leading-6 text-muted">Administrators see everything; regular users only manage their own courses.</p>
        </div>
    </section>
@endsection
