<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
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
                <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ __('ui.search_ads') }}">
                <button type="submit">{{ __('ui.search') }}</button>
            </form>

            <a href="{{ route('announcements.index') }}">{{ __('ui.all_ads') }}</a>
            <a href="{{ route('announcements.create') }}">{{ __('ui.create_ad') }}</a>
            <a href="{{ route('work-with-us.create') }}">{{ __('ui.work_with_us') }}</a>

            <div class="language-switcher" aria-label="Language selector">
                <a href="{{ route('language.change', 'it') }}" class="{{ app()->getLocale() === 'it' ? 'active' : '' }}">🇮🇹 IT</a>
                <a href="{{ route('language.change', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">🇬🇧 EN</a>
            </div>

            @auth
                @if (auth()->user()->is_revisor)
                    <a href="{{ route('revisor.index') }}">{{ __('ui.revisor_area') }}</a>
                @endif
                <span class="auth-status">{{ __('ui.logged_in') }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="link-button">{{ __('ui.logout') }}</button>
                </form>
            @else
                <span class="auth-status">{{ __('ui.register_prompt') }}</span>
                <a href="{{ route('login') }}">{{ __('ui.login') }}</a>
                <a href="{{ route('register') }}">{{ __('ui.register') }}</a>
            @endauth
        </nav>
    </header>

    <main class="page">
        {{ $slot }}
    </main>
</body>
</html>
