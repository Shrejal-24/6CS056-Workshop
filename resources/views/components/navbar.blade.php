@props(['current' => null])
@php
    $current = $current ?? (request()->route()?->getName() ?? '');
    $isActive = fn (string $prefix) => str_starts_with($current, $prefix) ? ' is-active' : '';
@endphp

<nav class="flex flex-col gap-1" aria-label="Primary">
    <p class="px-3 pb-2 pt-1 text-[11px] font-semibold uppercase tracking-[0.14em] text-slate-500">Menu</p>

    <a href="{{ route('dashboard') }}" class="sidebar-link{{ $isActive('dashboard') }}" @if(str_starts_with($current, 'dashboard')) aria-current="page" @endif>
        <svg class="sidebar-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" /></svg>
        <span>Dashboard</span>
    </a>

    <a href="{{ route('courses.index') }}" class="sidebar-link{{ $isActive('courses.') }}" @if(str_starts_with($current, 'courses.')) aria-current="page" @endif>
        <svg class="sidebar-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3-.512v14.25A8.989 8.989 0 0 0 18 18a8.966 8.966 0 0 0-6-2.292m0-14.25v14.25" /></svg>
        <span>Courses</span>
    </a>

    <a href="{{ route('students.index') }}" class="sidebar-link{{ $isActive('students.') }}" @if(str_starts_with($current, 'students.')) aria-current="page" @endif>
        <svg class="sidebar-icon" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" /></svg>
        <span>Students</span>
    </a>
</nav>
