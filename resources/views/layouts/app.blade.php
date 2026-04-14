<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menus App - @yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <header>
        <div class="header-brand">
            <h1>My Website</h1>
        </div>
        <nav class="main-nav">
            <a href="{{ route('home') }}" class="{{ Request::routeIs('home') ? 'active' : '' }}">
                Home
            </a>
            <a href="{{ route('photos') }}" class="{{ Request::routeIs('photos') ? 'active' : '' }}">
                Photos
            </a>
            <a href="{{ route('about') }}" class="{{ Request::routeIs('about') ? 'active' : '' }}">
                About
            </a>
            <a href="{{ route('contact') }}" class="{{ Request::routeIs('contact') ? 'active' : '' }}">
                Contact
            </a>
        </nav>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer>
        <div class="footer-content">
            <p><strong>Activity 11</strong></p>
            <p>Developed by: <em>Ana Luisa Quintero Arellano</em></p>
        </div>
    </footer>

</body>
</html>