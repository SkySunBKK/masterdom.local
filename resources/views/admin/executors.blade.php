@extends('layout.app')
@section('title', 'Модерация исполнителей — Администратор')
@section('content')
<div class="page-heading">
    <span class="eyebrow">Администрирование</span>
    <h1>Модерация исполнителей</h1>
    <p class="text-secondary">Проверьте данные профиля, услуги и портфолио перед принятием решения.</p>
</div>

@php($statusNames = ['draft' => 'Черновик', 'pending' => 'На модерации', 'approved' => 'Одобрен', 'rejected' => 'Отклонён', 'blocked' => 'Заблокирован'])

<form method="get" class="filter-panel mb-4">
    <div class="row g-2">
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">Все профили</option>
                <option value="pending" @selected(request('status') === 'pending')>На модерации</option>
                <option value="approved" @selected(request('status') === 'approved')>Одобрены</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Отклонены</option>
                <option value="blocked" @selected(request('status') === 'blocked')>Заблокированы</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">
<x-icon name="search" />Показать</button>
        </div>
    </div>
</form>

<div class="row g-3">
    @forelse($profiles as $profile)
        <div class="col-12">
            <div class="simple-card">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <div>
                        <h2 class="h5">{{ $profile->user->organization_name ?: $profile->user->surname . ' ' . $profile->user->name }}</h2>
                        <p class="small text-muted mb-0">
                            {{ $profile->user->login }} · {{ $profile->user->email }} · {{ $profile->user->phone }} · {{ $profile->user->city }}
                        </p>
                    </div>
                    <x-status-badge :status="$profile->moderation_status" :label="$statusNames[$profile->moderation_status] ?? $profile->moderation_status" />
                </div>

                <p class="mt-3 mb-2">{{ $profile->description }}</p>

                @if($profile->avatar_url)
                    <img class="small-profile-image mb-3" src="{{ asset($profile->avatar_url) }}" alt="Фото профиля">
                @endif

                @if($profile->moderation_comment)
                    <p class="small text-danger">Комментарий модератора: {{ $profile->moderation_comment }}</p>
                @endif

                @if($profile->user->services->count())
                    <h3 class="h6 mt-3">Услуги исполнителя</h3>
                    <ul class="small mb-3">
                        @foreach($profile->user->services as $service)
                            <li>
                                {{ $service->serviceType->name }} — от {{ number_format($service->min_price, 0, ',', ' ') }} ₽ / {{ $service->unit }}
                                <x-status-badge :status="$service->moderation_status" :label="$service->moderation_status === 'approved' ? 'Одобрена' : 'На проверке'" />
                            </li>
                        @endforeach
                    </ul>
                @endif

                @if($profile->portfolio->count())
                    <h3 class="h6">Портфолио</h3>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach($profile->portfolio as $item)
                            <a href="{{ asset($item->image_url) }}" target="_blank">
                                <img class="application-photo" src="{{ asset($item->image_url) }}" alt="Работа исполнителя">
                            </a>
                        @endforeach
                    </div>
                @endif

                <form method="post" action="{{ route('admin.executors.moderate', $profile->user) }}" class="row g-2 mt-2">
                    @csrf
                    <div class="col-md-3">
                        <select class="form-select" name="decision">
                            <option value="approved">Одобрить</option>
                            <option value="rejected">Отклонить</option>
                            <option value="blocked">Приостановить деятельность</option>
                            <option value="active">Возобновить деятельность</option>
                        </select>
                    </div>
                    <div class="col-md-7">
                        <input class="form-control" name="reason" placeholder="Причина отклонения / блокировки">
                    </div>
                    <div class="col-12">
                        <x-confirm-action id="confirm-executor-{{ $profile->id }}" label="Подтверждаю выбранное решение по профилю исполнителя" />
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100">
<x-icon name="check" />Сохранить</button>
                    </div>
                </form>

                <a class="small text-link d-inline-block mt-2" href="{{ route('admin.users.show', $profile->user) }}">Подробная информация о пользователе <x-icon name="arrow-right" class="icon-after" />
</a>
            </div>
        </div>
    @empty
        <div class="col-12">
<div class="empty-state">Профили не найдены.</div>
</div>
    @endforelse
</div>
<div class="mt-4">{{ $profiles->links() }}</div>
@endsection
