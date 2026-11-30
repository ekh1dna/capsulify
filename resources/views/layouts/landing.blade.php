<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Capsulify')</title>
    <script src="{{ asset('js/theme.js') }}?v={{ filemtime(public_path('js/theme.js')) }}"></script>
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}?v={{ filemtime(public_path('css/theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}?v={{ filemtime(public_path('css/landing.css')) }}">
</head>
<body>
    <div class="landing-shell">
        <header class="landing-header">
            <a class="brand" href="{{ url('/') }}">Capsulify</a>

            <div class="landing-header-actions">
                <button class="theme-toggle" type="button" aria-pressed="false">Тема</button>

                @auth
                    <a class="button secondary" href="{{ route('home') }}">Приложение</a>
                @else
                    <a class="link-button" href="{{ route('login') }}">Вход</a>
                    <a class="button" href="{{ route('register') }}">Регистрация</a>
                @endauth
            </div>
        </header>

        <main class="landing-main">
            @yield('content')
        </main>

        <footer class="landing-footer">
            <div class="footer-grid">
                <div class="footer-brand">
                    <span class="brand">Capsulify</span>
                    <p>Личная база знаний для заметок, файлов и задач.</p>
                </div>

                <div class="footer-column">
                    <h4>Продукт</h4>
                    <a href="#">Приложение</a>
                    <a href="#">Возможности</a>
                    <a href="#">Тарифы</a>
                </div>

                <div class="footer-column">
                    <h4>Компания</h4>
                    <a href="#">О нас</a>
                    <a href="#">Контакты</a>
                </div>

                <div class="footer-column">
                    <h4>Правовое</h4>
                    <a href="#">Политика конфиденциальности</a>
                    <a href="#">Условия использования</a>
                </div>
            </div>

            <div class="footer-bottom">
                <span>© {{ date('Y') }} Capsulify</span>
            </div>
        </footer>
    </div>

    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
