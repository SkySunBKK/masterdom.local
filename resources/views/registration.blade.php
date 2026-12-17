@extends('layout.app')
@section('title')
    Главная
@endsection
@section('content')
    <h1 class="marg">Регистрация</h1>
    <form method="post" action="{{route('register')}}">
        @csrf
        @method('post')
        <div class="mb-3">
            <label for="surname" class="form-label">Фамилия</label>
            <input type="text" class="form-control @error('surname') is-invalid @enderror" id="surname" name="surname">
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('surname')
                {{$message}}
                @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Имя</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name">
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('name')
                {{$message}}
                @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="patronymic" class="form-label">Отчество</label>
            <input type="text" class="form-control @error('patronymic') is-invalid @enderror" id="patronymic" name="patronymic">
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('patronymic')
                {{$message}}
                @enderror
            </div>
        </div>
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
            <label for="email" class="form-label">Почта</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email">
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('email')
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
        <div class="mb-3">
            <label for="password" class="form-label">Повторите пароль</label>
            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password_confirmation">
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('password')
                {{$message}}
                @enderror
            </div>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="agree" name="agree">
            <label class="form-check-label @error('checkbox') is-invalid @enderror" for="exampleCheck1">Согласен с пд</label>
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('checkbox')
                {{$message}}
                @enderror
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Отправить</button>
    </form>
@endsection
