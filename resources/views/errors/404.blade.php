@extends('layouts.landing')

@section('title', '404 — страница не найдена')

@section('content')
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">404</h1>
            <p class="hero-subtitle">Страница не найдена. Проверьте адрес или вернитесь туда, откуда пришли.</p>

            @php
                $back = url()->previous('/');
                if ($back === url()->current()) {
                    $back = url('/');
                }
            @endphp

            <div class="hero-actions">
                <a class="button" href="{{ $back }}">Перейти на прошлую страницу</a>
                <a class="button secondary" href="{{ url('/') }}">На главную</a>
            </div>
        </div>
    </section>
@endsection
