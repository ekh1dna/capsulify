<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Capsulify')</title>
    <script src="{{ asset('js/theme.js') }}?v={{ filemtime(public_path('js/theme.js')) }}"></script>
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}?v={{ filemtime(public_path('css/theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/categories.css') }}?v={{ filemtime(public_path('css/categories.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/notes.css') }}?v={{ filemtime(public_path('css/notes.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/search.css') }}?v={{ filemtime(public_path('css/search.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ filemtime(public_path('css/dashboard.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/modal.css') }}?v={{ filemtime(public_path('css/modal.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/toast.css') }}?v={{ filemtime(public_path('css/toast.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/mobile.css') }}?v={{ filemtime(public_path('css/mobile.css')) }}">
</head>
<body>
    <div class="shell">
        <header class="topbar">
            <div class="topbar-start">
                <a class="brand" href="{{ route('home') }}">Capsulify</a>
                <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="main-nav">Меню</button>
            </div>

            <nav id="main-nav" class="nav">
                <a href="{{ route('categories.index') }}">Категории</a>
                <a href="{{ route('files.index') }}">Файлы</a>
                <a href="{{ route('notes.index') }}">Заметки</a>
                <a href="{{ route('search') }}">Поиск</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="link-button">Выйти</button>
                </form>
            </nav>

            <button class="theme-toggle" type="button" aria-pressed="false">Тема</button>
        </header>

        <main class="page">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>

    @include('partials.modal')
    @include('partials.rename-modal')
    @include('partials.toasts')

    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
