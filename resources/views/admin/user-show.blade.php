@extends('layout.app')
@section('title', 'Пользователь ' . $user->login . ' — Администратор')
@section('content')
@php($roleNames = ['customer' => 'Заказчик', 'executor' => 'Исполнитель', 'admin' => 'Администратор'])
@php($statusNames = ['draft' => 'Черновик', 'pending' => 'На модерации', 'approved' => 'Одобрен', 'rejected' => 'Отклонён', 'blocked' => 'Заблокирован'])

<div class="page-heading">
    <a href="{{ route('admin.users') }}" class="text-link"><x-icon name="arrow-left" class="icon-before" /> Все пользователи</a>
    <h1 class="mt-3">{{ $user->surname }} {{ $user->name }} {{ $user->patronymic }}</h1>
    <p class="text-secondary mb-0">{{ $user->login }} · {{ $user->email }} · {{ $user->phone }}</p>
</div>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="simple-card">
            <h2 class="h5">Основная информация</h2>
            <div class="row g-2 small mt-2">
                <div class="col-6"><strong>Роль:</strong> {{ $roleNames[$user->role->name] ?? $user->role->name }}</div>
                <div class="col-6"><strong>Город:</strong> {{ $user->city ?: '—' }}</div>
                <div class="col-12"><strong>Организация:</strong> {{ $user->organization_name ?: '—' }}</div>
                @if($user->category)
                    <div class="col-12"><strong>Основная категория:</strong> {{ $user->category->name }}</div>
                @endif
                <div class="col-12"><strong>Дата регистрации:</strong> {{ $user->created_at?->format('d.m.Y H:i') }}</div>
                <div class="col-12">
                    <strong>Статус:</strong>
                    @if($user->is_blocked)
                        <span class="badge text-bg-danger">Заблокирован</span>
                        @if($user->block_reason)
                            <span class="text-danger">{{ $user->block_reason }}</span>
                        @endif
                    @else
                        <span class="badge text-bg-success">Активен</span>
                    @endif
                </div>
            </div>
        </div>

        @if($user->isExecutor() && $user->profile)
            <div class="simple-card mt-4">
                <h2 class="h5">Профиль исполнителя</h2>
                <p class="small text-muted mb-2">
                    Статус модерации:
                    <span class="badge text-bg-light">{{ $statusNames[$user->profile->moderation_status] ?? $user->profile->moderation_status }}</span>
                </p>
                @if($user->profile->moderation_comment)
                    <p class="small text-danger">Комментарий модератора: {{ $user->profile->moderation_comment }}</p>
                @endif
                <p>{{ $user->profile->description }}</p>
                @if($user->profile->avatar_url)
                    <img class="small-profile-image mb-3" src="{{ asset($user->profile->avatar_url) }}" alt="Фото профиля">
                @endif
                @if($user->profile->portfolio->count())
                    <h3 class="h6">Портфолио</h3>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($user->profile->portfolio as $item)
                            <a href="{{ asset($item->image_url) }}" target="_blank">
                                <img class="application-photo" src="{{ asset($item->image_url) }}" alt="Работа исполнителя">
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

        @if($user->isExecutor())
            <div class="simple-card mt-4">
                <h2 class="h5">Услуги исполнителя</h2>
                @forelse($services as $service)
                    <div class="small border-bottom py-2">
                        <strong>{{ $service->serviceType->name }}</strong>
                        <div>{{ $service->description }}</div>
                        <div>от {{ number_format($service->min_price, 0, ',', ' ') }} ₽ / {{ $service->unit }}</div>
                        <span class="badge text-bg-light">{{ $service->is_active ? ($service->moderation_status === 'approved' ? 'Опубликована' : 'На проверке') : 'Скрыта' }}</span>
                    </div>
                @empty
                    <p class="small text-muted mb-0">Услуги не добавлены.</p>
                @endforelse
            </div>
        @endif
    </div>

    <div class="col-lg-7">
        <div class="simple-card">
            <h2 class="h5">Заявки заказчика</h2>
            @forelse($applications as $application)
                <div class="history-list">
                    <div>
                        <a href="{{ route('admin.applications.show', $application) }}">#{{ $application->id }} · {{ $application->title }}</a>
                        <span class="badge text-bg-light">{{ $application->status->name }}</span>
                        <span>{{ $application->created_at->format('d.m.Y') }}</span>
                    </div>
                </div>
            @empty
                <p class="small text-muted">Заявок нет.</p>
            @endforelse
            @if($applications->hasPages())
                <div class="mt-3">{{ $applications->links() }}</div>
            @endif
        </div>

        <div class="simple-card mt-4">
            <h2 class="h5">Заказы исполнителя</h2>
            @forelse($orders as $order)
                <div class="history-list">
                    <div>
                        <a href="{{ route('admin.applications.show', $order->application) }}">#{{ $order->application->id }} · {{ $order->application->title }}</a>
                        <span class="badge text-bg-light">{{ $order->application->status->name }}</span>
                        <span>{{ number_format($order->total_cost, 2, ',', ' ') }} ₽</span>
                    </div>
                    <p class="small text-muted mb-0">Заказчик: {{ $order->application->customer->surname }} {{ $order->application->customer->name }}</p>
                </div>
            @empty
                <p class="small text-muted">Заказов нет.</p>
            @endforelse
            @if($orders->hasPages())
                <div class="mt-3">{{ $orders->links() }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
