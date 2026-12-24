@extends('layout.app')
@section('title', 'Личный кабинет — МастерДом')
@section('content')
<div class="page-heading">
    <span class="eyebrow">Личный кабинет</span>
    <h1>{{ $user->isExecutor() ? 'Профиль исполнителя' : 'Профиль заказчика' }}</h1>
    <p class="text-secondary">Управляйте личными данными, услугами и заказами.</p>
</div>

@if($user->isExecutor())
    <div class="profile-moderation-state mb-4">
        <div class="d-flex align-items-center flex-wrap gap-2 mb-2">
            <strong>Статус профиля:</strong>
            <x-status-badge :status="$profile->moderation_status" :label="['draft' => 'Черновик', 'pending' => 'На модерации', 'approved' => 'Одобрен', 'rejected' => 'Отклонён', 'blocked' => 'Заблокирован'][$profile->moderation_status] ?? $profile->moderation_status" />
        </div>
        @if($profile->moderation_status === 'pending')
            <div class="alert alert-warning mb-0">Профиль находится на модерации. До одобрения вы не сможете отправлять предложения.</div>
        @elseif($profile->moderation_status === 'approved')
            <div class="alert alert-success mb-0">Профиль одобрен и доступен заказчикам.</div>
        @elseif($profile->moderation_status === 'rejected')
            <div class="alert alert-danger mb-0">Профиль отклонён. Исправьте замечания администратора: {{ $profile->moderation_comment }}</div>
        @elseif($profile->moderation_status === 'blocked')
            <div class="alert alert-danger mb-0">Деятельность исполнителя приостановлена администратором: {{ $profile->moderation_comment }}</div>
        @else
            <div class="alert alert-info mb-0">Заполните профиль и отправьте его на модерацию.</div>
        @endif
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-7">
        <div class="simple-card">
            <h2 class="h4 mb-3">Личные данные</h2>
            <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Фамилия</label>
                        <input class="form-control" name="surname" value="{{ old('surname', $user->surname) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Имя</label>
                        <input class="form-control" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Отчество</label>
                        <input class="form-control" name="patronymic" value="{{ old('patronymic', $user->patronymic) }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Телефон</label>
                        <input class="form-control" name="phone" value="{{ old('phone', $user->phone) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Электронная почта</label>
                        <input class="form-control" type="email" name="email" value="{{ old('email', $user->email) }}" required>
                    </div>

                    @if($user->isExecutor())
                        <div class="col-md-6">
                            <label class="form-label">Название организации</label>
                            <input class="form-control" name="organization_name" value="{{ old('organization_name', $user->organization_name) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Город</label>
                            <input class="form-control" name="city" value="{{ old('city', $user->city) }}" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Основная категория услуг</label>
                            <select class="form-select" name="category_id" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $user->category_id) == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Описание деятельности</label>
                            <textarea class="form-control" name="description" rows="4" required>{{ old('description', $profile->description) }}</textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Фотография профиля</label>
                            @if($profile->avatar_url)
                                <img class="small-profile-image d-block mb-2" src="{{ asset($profile->avatar_url) }}" alt="Фото профиля">
                            @endif
                            <input class="form-control" type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                    @endif

                    <div class="col-12 d-flex flex-wrap gap-2">
                        <button class="btn btn-primary" name="action" value="save">
<x-icon name="check" />Сохранить</button>
                        @if($user->isExecutor() && in_array($profile->moderation_status, ['draft', 'rejected'], true))
                            <button class="btn btn-outline-primary" name="action" value="submit">
<x-icon name="check" />Сохранить и отправить на модерацию</button>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <div class="simple-card mt-4">
            <h2 class="h5">Изменение пароля</h2>
            <form method="post" action="{{ route('profile.password') }}">
                @csrf
                <div class="mb-2">
                    <label class="form-label">Текущий пароль</label>
                    <input type="password" class="form-control" name="current_password" required>
                </div>
                <div class="mb-2">
                    <label class="form-label">Новый пароль</label>
                    <input type="password" class="form-control" name="password" required minlength="6">
                </div>
                <div class="mb-3">
                    <label class="form-label">Повторите новый пароль</label>
                    <input type="password" class="form-control" name="password_confirmation" required>
                </div>
                <button class="btn btn-outline-primary">
<x-icon name="edit" />Изменить пароль</button>
            </form>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="simple-card mb-4">
            <h2 class="h5">Быстрые переходы</h2>
            @if($user->isCustomer())
                <a class="btn btn-primary w-100 mb-2" href="{{ route('applications.create') }}">Создать заявку</a>
                <a class="btn btn-outline-primary w-100" href="{{ route('applications.index') }}">Мои заявки</a>
            @else
                <a class="btn btn-primary w-100 mb-2" href="{{ route('executor.applications') }}">Доступные заявки</a>
                <a class="btn btn-outline-primary w-100" href="{{ route('executor.orders') }}">Мои заказы</a>
            @endif
            <a class="btn btn-light w-100 mt-2" href="{{ route('support.index') }}">Обращения в поддержку</a>
        </div>

        <div class="simple-card mb-4">
            <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                <h2 class="h5 mb-0">Уведомления</h2>
                @if($unreadCount > 0)
                    <span class="badge text-bg-danger">{{ $unreadCount }} новых</span>
                @endif
            </div>
            @forelse($notifications as $notification)
                <div class="notification-card mb-2 {{ $notification->is_read ? 'is-read' : '' }}">
                    <div class="d-flex justify-content-between gap-2">
                        <strong>{{ $notification->title }}</strong>
                        <span class="small text-muted">{{ $notification->created_at->format('d.m.Y H:i') }}</span>
                    </div>
                    <p class="small mb-1 mt-1">{{ $notification->message }}</p>
                    @if(!$notification->is_read)
                        <form method="post" action="{{ route('notifications.read', $notification) }}">
                            @csrf
                            <button class="btn btn-sm btn-outline-primary notification-read-button">
<x-icon name="check" />Отметить прочитанным</button>
                        </form>
                    @endif
                </div>
            @empty
                <p class="small text-muted mb-0">Уведомлений пока нет.</p>
            @endforelse
            <a href="{{ route('notifications.index') }}" class="btn btn-light w-100 mt-2">Все уведомления</a>
        </div>

        @if($user->isExecutor())
            <div class="simple-card">
                <h2 class="h5">Портфолио</h2>
                <div class="row g-2 mb-3">
                    @forelse($portfolio as $item)
                        <div class="col-6">
                            <div class="portfolio-card">
                                <img src="{{ asset($item->image_url) }}" alt="Работа">
                                @if($item->description)
                                    <p class="small p-2 mb-0">{{ $item->description }}</p>
                                @endif
                                <form method="post" action="{{ route('profile.portfolio.delete', $item) }}" class="p-2">
                                    @csrf
                                    <x-confirm-action id="confirm-portfolio-{{ $item->id }}" label="Подтверждаю удаление фотографии" />
                                    <button class="btn btn-sm btn-outline-danger w-100">
<x-icon name="delete" />Удалить</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <p class="small text-muted">Фотографий пока нет.</p>
                    @endforelse
                </div>
                <form method="post" action="{{ route('profile.portfolio.add') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Фото выполненной работы</label>
                        <input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Описание</label>
                        <input class="form-control" name="description" maxlength="500">
                    </div>
                    <button class="btn btn-outline-primary btn-sm portfolio-add-button">
<x-icon name="upload" />Добавить в портфолио</button>
                </form>
            </div>
        @endif
    </div>
</div>

@if($user->isExecutor())
    <section class="section-block">
        <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
            <h2 class="section-title mb-0">Мои услуги</h2>
        </div>
        <div class="row g-3">
            @forelse($services as $service)
                <div class="col-md-6 col-lg-4">
                    <div class="simple-card h-100">
                        <div class="d-flex justify-content-between gap-2">
                            <strong>{{ $service->serviceType->name }}</strong>
                            <x-status-badge :status="!$service->is_active ? 'Скрыта' : ($service->moderation_status === 'approved' ? 'Опубликована' : 'На проверке')" />
                        </div>
                        <p class="small text-secondary mt-2">{{ $service->description }}</p>
                        <p class="fw-semibold">от {{ number_format($service->min_price, 0, ',', ' ') }} ₽ / {{ $service->unit }}</p>
                        <details class="mb-2">
                            <summary class="text-link small">Редактировать услугу</summary>
                            <form method="post" action="{{ route('executor.services.update', $service) }}" enctype="multipart/form-data" class="mt-2">
                                @csrf
                                <div class="mb-2">
                                    <select class="form-select form-select-sm" name="service_type_id" required>
                                        @foreach($serviceTypes as $type)
                                            <option value="{{ $type->id }}" @selected($service->service_type_id === $type->id)>{{ $type->subcategory->category->name }} / {{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="mb-2">
                                    <input class="form-control form-control-sm" type="number" step="0.01" min="0" name="min_price" value="{{ $service->min_price }}" required>
                                </div>
                                <div class="mb-2">
                                    <input class="form-control form-control-sm" name="unit" value="{{ $service->unit }}" required>
                                </div>
                                <div class="mb-2">
                                    <textarea class="form-control form-control-sm" name="description" rows="3" required>{{ $service->description }}</textarea>
                                </div>
                                <div class="mb-2">
                                    <input class="form-control form-control-sm" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
                                </div>
                                <button class="btn btn-sm btn-outline-primary">
<x-icon name="check" />Сохранить</button>
                            </form>
                        </details>
                        <form method="post" action="{{ route('executor.services.delete', $service) }}">
                            @csrf
                            <x-confirm-action id="confirm-service-{{ $service->id }}" label="Подтверждаю {{ $service->is_active ? 'скрытие' : 'восстановление' }} предложения" />
                            <button class="btn btn-sm btn-outline-{{ $service->is_active ? 'danger' : 'success' }}">{{ $service->is_active ? 'Скрыть предложение' : 'Восстановить предложение' }}</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-muted">Добавьте услуги, которые вы предоставляете.</p>
                </div>
            @endforelse
        </div>

        <div class="simple-card mt-3">
            <h3 class="h5">Добавить услугу</h3>
            <form method="post" action="{{ route('executor.services.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Вид услуги</label>
                        <select class="form-select" name="service_type_id" required>
                            <option value="">Выберите услугу</option>
                            @foreach($serviceTypes as $type)
                                <option value="{{ $type->id }}">{{ $type->subcategory->category->name }} / {{ $type->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Минимальная стоимость, ₽</label>
                        <input type="number" step="0.01" min="0" class="form-control" name="min_price" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Единица</label>
                        <select class="form-select" name="unit" required>
                            <option>услуга</option>
                            <option>час</option>
                            <option>м²</option>
                            <option>пог. м</option>
                            <option>шт.</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Фото</label>
                        <input class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Описание</label>
                        <textarea class="form-control" name="description" rows="3" required>
</textarea>
                    </div>
                    <div class="col-12">
                        <button class="btn btn-primary">
<x-icon name="plus" />Добавить услугу</button>
                    </div>
                </div>
            </form>
        </div>
    </section>
@endif
@endsection
