@extends('layout.app')
@section('title', 'Регистрация — МастерДом')
@section('content')
    <div class="auth-page registration-page">
        <h1 class="marg">Регистрация</h1>
        <form method="post" action="{{ route('register') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="surname">Фамилия</label>
                    <input class="form-control @error('surname') is-invalid @enderror" id="surname" name="surname" value="{{ old('surname') }}" required>
                    @error('surname')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="name">Имя</label>
                    <input class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="patronymic">Отчество</label>
                    <input class="form-control @error('patronymic') is-invalid @enderror" id="patronymic" name="patronymic" value="{{ old('patronymic') }}">
                    @error('patronymic')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="login">Логин</label>
                    <input class="form-control @error('login') is-invalid @enderror" id="login" name="login" value="{{ old('login') }}" required>
                    @error('login')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="phone">Телефон (только цифры)</label>
                    <input class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" required>
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12">
                    <label class="form-label" for="email">Электронная почта</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="password">Пароль</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="password_repeat">Повторите пароль</label>
                    <input type="password" class="form-control @error('password_repeat') is-invalid @enderror" id="password_repeat" name="password_repeat" required>
                    @error('password_repeat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 registration-role-section">
                    <label class="form-label d-block">Тип аккаунта</label>
                    <input class="registration-role-radio" type="radio" name="role" id="role_customer" value="customer" @checked(old('role', 'customer') === 'customer')required>
                    <label class="registration-role-label" for="role_customer">Заказчик</label>
                    <input class="registration-role-radio" type="radio" name="role" id="role_executor" value="executor"@checked(old('role') === 'executor')>
                    <label class="registration-role-label" for="role_executor">Исполнитель</label>
                    @error('role')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                    <div class="executor-fields">
                        <div class="executor-field executor-field-full">
                            <label class="form-label" for="organization_name">
                                Название организации (необязательно)
                            </label>
                            <input class="form-control @error('organization_name') is-invalid @enderror" id="organization_name" name="organization_name" value="{{ old('organization_name') }}">
                            @error('organization_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="executor-field">
                            <label class="form-label" for="city">Город</label>
                            <input class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city') }}">
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="executor-field">
                            <label class="form-label" for="category_id">Основная категория услуг</label>
                            <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                                <option value="">Выберите категорию</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"@selected(old('category_id') == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <div class="form-check">
                        <input class="form-check-input @error('rules') is-invalid @enderror" type="checkbox" id="rules" name="rules" value="1" @checked(old('rules'))required>
                        <label class="form-check-label" for="rules">
                            Согласен с правилами использования платформы
                        </label>
                        @error('rules')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="col-12">
                    <button class="btn btn-primary w-100" type="submit">
                        <x-icon name="register" />
                        Создать аккаунт
                    </button>
                    <p class="auth-register">Уже зарегистрированы? <a href="{{ route('auth') }}">Войти</a></p>
                </div>
            </div>
        </form>
    </div>
@endsection
