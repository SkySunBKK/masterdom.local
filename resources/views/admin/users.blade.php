@extends('layout.app')
@section('title', 'Пользователи — Администратор')
@section('content')
<div class="page-heading">
    <span class="eyebrow">Администрирование</span>
    <h1>Пользователи</h1>
</div>

@php($roleNames = ['customer' => 'Заказчик', 'executor' => 'Исполнитель', 'admin' => 'Администратор'])

<form method="get" class="filter-panel mb-4">
    <div class="row g-2">
        <div class="col-md-4">
            <input class="form-control" name="q" value="{{ request('q') }}" placeholder="Логин, ФИО или почта">
        </div>
        <div class="col-md-3">
            <select class="form-select" name="role">
                <option value="">Все роли</option>
                <option value="customer" @selected(request('role') === 'customer')>Заказчики</option>
                <option value="executor" @selected(request('role') === 'executor')>Исполнители</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">
<x-icon name="search" />Найти</button>
        </div>
    </div>
</form>

<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Пользователь</th>
                <th>Роль</th>
                <th>Город</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr>
                    <td>
                        <strong>{{ $user->surname }} {{ $user->name }}</strong>
                        <div class="small text-muted">{{ $user->login }} · {{ $user->email }} · {{ $user->phone }}</div>
                    </td>
                    <td>{{ $roleNames[$user->role->name] ?? $user->role->name }}</td>
                    <td>{{ $user->city }}</td>
                    <td>
                        @if($user->is_blocked)
                            <x-status-badge status="Заблокирован" />
                            @if($user->block_reason)
                                <div class="small text-danger">{{ $user->block_reason }}</div>
                            @endif
                        @else
                            <x-status-badge status="Активен" />
                        @endif
                    </td>
                    <td>
                        <div class="d-flex flex-column gap-2">
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.users.show', $user) }}">Подробнее <x-icon name="arrow-right" class="icon-after" />
</a>

                            <details>
                                <summary class="text-link small">Редактировать</summary>
                                <form method="post" action="{{ route('admin.users.update', $user) }}" class="mt-2">
                                    @csrf
                                    <div class="mb-1">
                                        <input class="form-control form-control-sm" name="surname" value="{{ $user->surname }}" required>
                                    </div>
                                    <div class="mb-1">
                                        <input class="form-control form-control-sm" name="name" value="{{ $user->name }}" required>
                                    </div>
                                    <div class="mb-1">
                                        <input class="form-control form-control-sm" name="patronymic" value="{{ $user->patronymic }}" placeholder="Отчество">
                                    </div>
                                    <div class="mb-1">
                                        <input class="form-control form-control-sm" name="phone" value="{{ $user->phone }}" required>
                                    </div>
                                    <div class="mb-1">
                                        <input class="form-control form-control-sm" type="email" name="email" value="{{ $user->email }}" required>
                                    </div>
                                    <div class="mb-1">
                                        <input class="form-control form-control-sm" name="city" value="{{ $user->city }}" placeholder="Город">
                                    </div>
                                    <button class="btn btn-sm btn-primary">
<x-icon name="check" />Сохранить</button>
                                </form>
                            </details>

                            <form method="post" action="{{ route('admin.users.toggle', $user) }}">
                                @csrf
                                @if(!$user->is_blocked)
                                    <input type="text" name="block_reason" class="form-control form-control-sm mb-1" placeholder="Причина блокировки" required>
                                    <x-confirm-action id="confirm-user-{{ $user->id }}" label="Подтверждаю блокировку пользователя" />
                                    <button class="btn btn-sm btn-outline-danger">Заблокировать</button>
                                @else
                                    <x-confirm-action id="confirm-user-{{ $user->id }}" label="Подтверждаю разблокировку пользователя" />
                                    <button class="btn btn-sm btn-outline-success">Разблокировать</button>
                                @endif
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Пользователи не найдены.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-3">{{ $users->links() }}</div>
@endsection
