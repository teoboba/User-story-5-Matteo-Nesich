<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Presto' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ route('home') }}">Presto</a>

        <nav class="nav">
            <form method="GET" action="{{ route('search.index') }}" class="nav-search">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cerca annunci">
                <button type="submit">Cerca</button>
            </form>

            <a href="{{ route('announcements.index') }}">Tutti gli annunci</a>
            <a href="{{ route('announcements.create') }}">Inserisci annuncio</a>
            <a href="{{ route('work-with-us.create') }}">Lavora con noi</a>

            @auth
                @if (auth()->user()->is_revisor)
                    <a href="{{ route('revisor.index') }}">Area revisore</a>
                @endif
                <span class="auth-status">Sei loggato</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="link-button">Logout</button>
                </form>
            @else
                <span class="auth-status">Effettua la registrazione</span>
                <a href="{{ route('login') }}">Login</a>
                <a href="{{ route('register') }}">Registrati</a>
            @endauth
        </nav>
    </header>

    <main class="page">
        {{ $slot }}
    </main>
</body>
</html>
