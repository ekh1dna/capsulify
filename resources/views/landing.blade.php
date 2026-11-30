@extends('layouts.landing')

@section('title', 'Capsulify')

@section('content')
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Личная база знаний без лишнего шума</h1>
            <p class="hero-subtitle">Capsulify помогает хранить заметки, файлы и категории в одном месте, быстро находить нужное и не терять детали.</p>

            <div class="hero-actions">
                @auth
                    <a class="button" href="{{ route('home') }}">Открыть приложение</a>
                @else
                    <a class="button" href="{{ route('register') }}">Начать бесплатно</a>
                    <a class="button secondary" href="{{ route('login') }}">Войти</a>
                @endauth
            </div>
        </div>
    </section>

    <section class="benefits">
        <h2 class="section-title">Преимущества</h2>

        <div class="benefit-grid">
            <article class="benefit-card">
                <h3>Структура</h3>
                <p>Категории и заметки помогают разложить информацию по полочкам без сложной настройки.</p>
            </article>

            <article class="benefit-card">
                <h3>Приватность</h3>
                <p>Файлы хранятся в приватном хранилище, а доступ к данным есть только у владельца.</p>
            </article>

            <article class="benefit-card">
                <h3>Быстрый поиск</h3>
                <p>Единый поиск по заметкам и файлам находит нужное за пару секунд.</p>
            </article>

            <article class="benefit-card">
                <h3>Контроль задач</h3>
                <p>Сроки выполнения и отметка готовности держат дела под контролем.</p>
            </article>
        </div>
    </section>
@endsection
