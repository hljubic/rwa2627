<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Knjižnica') | RWA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2.0.6/css/pico.min.css">
</head>
<body>
    <main class="container">
        <nav>
            <ul>
                <li><strong>Knjižnica</strong></li>
            </ul>
            <ul>
                <li><a href="{{ route('authors.index') }}">Autori</a></li>
                <li><a href="{{ route('books.index') }}">Knjige</a></li>
            </ul>
        </nav>

        @if (session('success'))
            <article style="border-left: 4px solid #2e7d32;">{{ session('success') }}</article>
        @endif

        @yield('content')
    </main>
</body>
</html>
