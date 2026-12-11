<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Workshop 2')</title>
</head>
<body>
    <header>
        <h1>Workshop 2 &mdash; MVC</h1>

        <nav>
            <a href="{{ route('students.index') }}">Students</a> |
            <a href="{{ route('courses.index') }}">Courses</a>
        </nav>
    </header>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <main>
        @yield('content')
    </main>
</body>
</html>
