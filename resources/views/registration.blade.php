@extends('layout.app')
@section('title')
    Регистрация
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
                @error('surname') {{$message}} @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Имя</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name">
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('name') {{$message}} @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="patronymic" class="form-label">Отчество</label>
            <input type="text" class="form-control @error('patronymic') is-invalid @enderror" id="patronymic" name="patronymic">
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('patronymic') {{$message}} @enderror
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
            <label for="phone" class="form-label">Телефон</label>
            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone">
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('phone')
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
            <label for="password_repeat" class="form-label">Повторите пароль</label>
            <input type="password" class="form-control @error('password_repeat') is-invalid @enderror" id="password_repeat" name="password_repeat">
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('password_repeat')
                {{$message}}
                @enderror
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Тип аккаунта</label>
            <div class="form-check">
                <input type="radio" class="form-check-input @error('role') is-invalid @enderror" id="role_customer" name="role" value="customer">
                <label class="form-check-label" for="role_customer">Заказчик</label>
            </div>
            <div class="form-check">
                <input type="radio" class="form-check-input @error('role') is-invalid @enderror" id="role_executor" name="role" value="executor">
                <label class="form-check-label" for="role_executor">Исполнитель</label>
            </div>
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('role')
                {{$message}}
                @enderror
            </div>
        </div>
        <div class="mb-3 executor-field">
            <label for="organization_name" class="form-label">Название организации</label>
            <input type="text" class="form-control @error('organization_name') is-invalid @enderror" id="organization_name" name="organization_name">
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('organization_name')
                {{$message}}
                @enderror
            </div>
        </div>
        <div class="mb-3 executor-field">
            <label for="city" class="form-label">Город</label>
            <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city">
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('city')
                {{$message}}
                @enderror
            </div>
        </div>
        <div class="mb-3 executor-field">
            <label for="main_category_id" class="form-label">Основная категория услуг</label>
            <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                @foreach($categories as $category)
                    <option value="{{$category->id}}">{{$category->name}}</option>
                @endforeach
            </select>
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('category_id') {{$message}} @enderror
            </div>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input @error('rules') is-invalid @enderror" id="rules" name="rules">
            <label class="form-check-label" for="rules">Согласен с правилами</label>
            <div class="invalid-feedback" id="validationServerUsernameFeedback">
                @error('rules')
                {{$message}}
                @enderror
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Отправить</button>
    </form>
@endsection
