@extends('layouts.landing')

@section('title', '500 — ошибка сервера')

@section('content')
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">500</h1>
            <p class="hero-subtitle">Внутренняя ошибка сервера. Попробуйте вернуться на главную и повторить действие позже.</p>

            <div class="hero-actions">
                <a class="button" href="{{ url('/') }}">На главную</a>
            </div>
        </div>
    </section>
@endsection
