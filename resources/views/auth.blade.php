@extends('layout.app')
@section('title', 'Вход — МастерДом')
@section('content')
    <div class="auth-page">
        <h1 class="marg">Вход в аккаунт</h1>
        <form method="post" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="login" class="form-label">Логин</label>
                <input type="text" class="form-control @error('login') is-invalid @enderror" id="login" name="login" value="{{ old('login') }}" required>
                @error('login')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary w-100">Войти</button>
            <p class="auth-register">
                Нет аккаунта? <a href="{{ route('registration') }}">Зарегистрироваться</a>
            </p>
        </form>
    </div>
@endsection
