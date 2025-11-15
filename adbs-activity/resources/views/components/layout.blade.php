<html>
    <head>
        <title>{{ $title ?? 'Sample Website' }}</title>
        <link rel="stylesheet" href="{{ asset(path: '/css/app.css') }}">
    </head>

    <body>
        <nav>
            <h3>Hello, this is my  website!</h3>
            <hr>
        </nav>
        {{ $slot }}
        <footer>
            <hr />
            <p>&copy; 2025 example.com</p>
        </footer>
    </body>
</html>