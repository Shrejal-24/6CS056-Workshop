<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Workshop 4')</title>
</head>
<body>
    <header>
        <h1>Training Institute &mdash; Workshop 4</h1>

        <x-navbar />
    </header>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <main>
        @yield('content')
    </main>
</body>
</html>
