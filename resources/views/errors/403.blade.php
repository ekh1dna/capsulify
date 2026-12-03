@extends('layouts.landing')

@section('title', '403 — доступ запрещён')

@section('content')
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">403</h1>
            <p class="hero-subtitle">Доступ запрещён. У вашей роли нет прав на эту страницу.</p>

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
