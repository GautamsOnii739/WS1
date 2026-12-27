<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>
</head>
<body>
    <x-navbar />

    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <main>
        @yield('content')
    </main>
</body>
</html>
