<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute') &mdash; Training Institute</title>
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-gray-50">
    <a href="#main-content" class="skip-link">Skip to main content</a>

    @auth
        {{-- Mobile sidebar backdrop --}}
        <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-navy-950/60 lg:hidden" data-sidebar-close></div>

        {{-- Sidebar --}}
        <aside id="app-sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-navy-900 text-white shadow-float transition-transform duration-200 lg:translate-x-0" aria-label="Application sidebar">
            <div class="flex items-center gap-3 border-b border-white/10 px-5 py-5">
                <span class="brand-mark" aria-hidden="true">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" /></svg>
                </span>
                <div class="min-w-0">
                    <p class="truncate text-sm font-bold leading-tight">Training Institute</p>
                    <p class="text-[11px] leading-tight text-slate-400">Management System</p>
                </div>
                <button type="button" class="icon-btn ml-auto !h-9 !w-9 border-white/10 bg-white/5 text-slate-300 hover:bg-white/10 hover:text-white lg:hidden" data-sidebar-close aria-label="Close navigation">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-4 py-5">
                <x-navbar />
            </div>

            <div class="border-t border-white/10 p-4">
                <div class="flex items-center gap-3">
                    <span class="avatar-initials" aria-hidden="true">{{ collect(explode(' ', auth()->user()->name))->take(2)->map(fn ($part) => strtoupper(substr($part, 0, 1)))->implode('') }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold leading-tight">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs leading-tight text-slate-400">{{ auth()->user()->email }}</p>
                    </div>
                </div>
                <span class="badge mt-3 {{ auth()->user()->role === 'admin' ? 'badge-info' : 'badge-muted' }} !bg-white/10 !text-slate-200 ring-white/10">{{ ucfirst(auth()->user()->role) }}</span>

                <form action="{{ route('logout') }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-control border border-white/10 bg-white/5 px-4 py-2.5 text-sm font-semibold text-slate-200 transition hover:border-white/20 hover:bg-white/10 hover:text-white">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9" /></svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-h-screen w-full flex-1 flex-col lg:pl-64">
            <header class="sticky top-0 z-20 border-b border-line bg-white/90 backdrop-blur">
                <div class="flex items-center gap-3 px-4 py-3 sm:px-6 lg:px-8">
                    <button type="button" class="icon-btn lg:hidden" data-sidebar-open aria-label="Open navigation">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
                    </button>
                    <div class="min-w-0">
                        <h1 class="truncate text-base font-bold text-ink">@yield('page-heading', 'Training Institute')</h1>
                        <p class="hidden text-xs text-muted sm:block">Workshop 6 &middot; Training Institute Management System</p>
                    </div>
                </div>
            </header>

            <main id="main-content" class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
                @if (session('success'))
                    <div class="alert alert-success" role="status">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                        <p class="alert-text font-medium">{{ session('success') }}</p>
                    </div>
                @endif

                @yield('content')
            </main>

            <x-footer />
        </div>
    @else
        <header class="border-b border-line bg-white">
            <div class="mx-auto flex w-full max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <a href="{{ url('/') }}" class="flex items-center gap-3">
                    <span class="brand-mark" aria-hidden="true">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.57 50.57 0 0 0-2.658-.813A59.905 59.905 0 0 1 12 3.493a59.902 59.902 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.697 50.697 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" /></svg>
                    </span>
                    <span>
                        <span class="block text-sm font-bold leading-tight text-ink">Training Institute</span>
                        <span class="block text-[11px] leading-tight text-muted">Management System</span>
                    </span>
                </a>
                <nav class="flex items-center gap-2" aria-label="Account">
                    <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
                </nav>
            </div>
        </header>

        <main id="main-content" class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 sm:px-6 lg:px-8 lg:py-10">
            @if (session('success'))
                <div class="alert alert-success" role="status">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                    <p class="alert-text font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @yield('content')
        </main>

        <x-footer />
    @endauth

    <script>
        (function () {
            var sidebar = document.getElementById('app-sidebar');
            var backdrop = document.getElementById('sidebar-backdrop');
            if (!sidebar) return;

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                if (backdrop) backdrop.classList.remove('hidden');
            }

            function closeSidebar() {
                if (window.innerWidth < 1024) sidebar.classList.add('-translate-x-full');
                if (backdrop) backdrop.classList.add('hidden');
            }

            document.querySelectorAll('[data-sidebar-open]').forEach(function (button) {
                button.addEventListener('click', openSidebar);
            });
            document.querySelectorAll('[data-sidebar-close]').forEach(function (element) {
                element.addEventListener('click', closeSidebar);
            });
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') closeSidebar();
            });
        })();
    </script>
</body>
</html>
