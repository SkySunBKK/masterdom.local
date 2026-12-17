@extends('layout.app')
@section('title')
    Авторизация
@endsection
@section('content')
    <h1 class="marg">Авторизация</h1>
    @if(session()->has('error'))
        <div class="alert alert-danger">
            {{session('error')}}
        </div>
    @endif

    <form method="post" action="{{route('login')}}">
        @csrf
        @method('post')
        <div class="mb-3">
            <label for="login" class="form-label">Логин</label>
            <input type="text" class="form-control @error('login') is-invalid @enderror" id="login" name="login">
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('login')
                {{$message}}
                @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="password" class="form-label">Пароль</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password">
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('password')
                {{$message}}
                @enderror
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Отправить</button>
        <p class="auth-register">
            Нет аккаунта? <a href="{{route('registration')}}">Зарегистрироваться</a>
        </p>
    </form>
@endsection
