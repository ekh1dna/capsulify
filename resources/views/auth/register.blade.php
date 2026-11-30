@extends('layouts.auth')

@section('title', 'Регистрация')

@section('content')
    <h1>Регистрация</h1>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label>
            Имя пользователя
            <input type="text" name="username" value="{{ old('username') }}" minlength="3" maxlength="20" required>
        </label>
        @error('username')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>
            Email
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>
        @error('email')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>
            Пароль
            <input type="password" name="password" minlength="6" required>
        </label>
        <p class="hint">Не менее 6 символов, обязательно буквы и цифры.</p>
        @error('password')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">Зарегистрироваться</button>
    </form>

    <div class="links">
        <a href="{{ route('login') }}">Вход</a>
    </div>
@endsection
