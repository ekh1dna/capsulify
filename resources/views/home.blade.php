@extends('layouts.app')

@section('title', 'Главная')

@section('content')
    <div class="page-header">
        <h1>Привет, {{ auth()->user()->username }}</h1>
    </div>

    <section class="quick-actions">
        <a class="button" href="{{ route('files.create') }}">Загрузить файл</a>
        <a class="button" href="{{ route('notes.create') }}">Создать заметку</a>
        <a class="button" href="{{ route('categories.create') }}">Создать категорию</a>
    </section>

    <section class="stats">
        <div class="stat-card">
            <span class="stat-value">{{ $notesCount }}</span>
            <span class="stat-label">Заметки</span>
        </div>
        <div class="stat-card">
            <span class="stat-value">{{ $categoriesCount }}</span>
            <span class="stat-label">Категории</span>
        </div>
        <div class="stat-card">
            <span class="stat-value">{{ $filesCount }}</span>
            <span class="stat-label">Файлы</span>
        </div>
    </section>

    <section class="deadline">
        <h2 class="dashboard-title">Требуют внимания</h2>

        @if ($deadlineNotes->isEmpty())
            <p class="empty">Нет заметок с приближающимся или просроченным сроком.</p>
        @else
            <ul class="deadline-list">
                @foreach ($deadlineNotes as $note)
                    <li class="deadline-item">
                        <div class="deadline-info">
                            <a href="{{ route('notes.show', $note) }}">{{ $note->title }}</a>
                            <span class="deadline-date">{{ $note->due_date->format('d.m.Y') }}</span>
                        </div>

                        @if ($note->due_date->lt($today))
                            <span class="badge badge-overdue">Просрочено</span>
                        @elseif ($note->due_date->eq($today))
                            <span class="badge badge-today">Сегодня</span>
                        @else
                            <span class="badge badge-soon">Скоро</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
