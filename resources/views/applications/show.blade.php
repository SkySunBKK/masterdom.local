@extends('layout.app')
@section('title', $application->title . ' — МастерДом')
@section('content')
<div class="page-heading">
    <a href="{{ route('applications.index') }}" class="text-link">
<x-icon name="arrow-left" class="icon-before" /> Мои заявки</a>
    <div class="application-title-row mt-3">
        <div>
            <span class="eyebrow">{{ $application->category->name }} / {{ $application->subcategory->name }}</span>
            <h1>{{ $application->title }}</h1>
            <p class="text-secondary mb-0">{{ $application->city }} · {{ $application->created_at->format('d.m.Y') }}</p>
        </div>
        <x-status-badge :status="$application->status->name" size="large" class="application-title-status" />
    </div>
</div>

@if($application->is_blocked)
    <div class="alert alert-danger">Заявка заблокирована администратором: {{ $application->block_reason }}</div>
@endif

<div class="row g-4">
    <div class="col-lg-7">
        <div class="simple-card">
            <h2 class="h5">Описание заявки</h2>
            <p>{{ $application->description }}</p>
            <div class="row small g-2">
                <div class="col-md-6">
<strong>Адрес:</strong> {{ $application->address }}</div>
                <div class="col-md-6">
<strong>Сроки:</strong> {{ optional($application->desired_start_date)->format('d.m.Y') }} – {{ optional($application->planned_end_date)->format('d.m.Y') }}</div>
                <div class="col-md-6">
<strong>Бюджет:</strong> {{ number_format($application->budget_min, 0, ',', ' ') }} – {{ number_format($application->budget_max, 0, ',', ' ') }} ₽</div>
                <div class="col-md-6">
<strong>Предложений:</strong> {{ $application->proposals->count() }}</div>
            </div>

            @if($application->photo_urls)
                <div class="d-flex flex-wrap gap-2 mt-3">
                    @foreach($application->photo_urls as $photo)
                        <a href="{{ asset($photo) }}" target="_blank">
<img class="application-photo" src="{{ asset($photo) }}" alt="Фото объекта">
</a>
                    @endforeach
                </div>
            @endif

            @if(!$application->is_blocked && in_array($application->status->name, ['Открыта', 'Выбор исполнителя'], true) && !$application->proposals->contains('status', 'Принято'))
                <div class="mt-3 d-flex gap-2 flex-wrap">
                    @if($application->status->name === 'Открыта' && $application->proposals->contains('status', 'Ожидает рассмотрения'))
                        <form method="post" action="{{ route('applications.chooseExecutor', $application) }}">
                            @csrf
                            <x-confirm-action id="confirm-choose-executor-{{ $application->id }}" label="Подтверждаю переход к выбору исполнителя" />
                            <button class="btn btn-primary btn-sm">Перейти к выбору исполнителя</button>
                        </form>
                    @endif
                    <a class="btn btn-outline-primary btn-sm application-edit-button" href="{{ route('applications.edit', $application) }}">Редактировать</a>
                    <form method="post" action="{{ route('applications.cancel', $application) }}">
                        @csrf
                        <x-confirm-action id="confirm-cancel-{{ $application->id }}" label="Подтверждаю отмену заявки" />
                        <button class="btn btn-outline-danger btn-sm">Отменить заявку</button>
                    </form>
                </div>
            @endif

            @if($application->proposals->contains('status', 'Принято') && in_array($application->status->name, ['В работе', 'На проверке'], true))
                <a class="btn btn-outline-primary btn-sm mt-3" href="{{ route('support.index', ['application_id' => $application->id]) }}">Создать обращение по заказу</a>
            @endif
        </div>

        @if($application->steps->count())
            <div class="simple-card mt-4">
                <h2 class="h5">Этапы выполнения</h2>
                @foreach($application->steps as $step)
                    <div class="step-item">
                        <div class="application-step-heading">
                            <strong>{{ $step->title }}</strong>
                            <x-status-badge :status="$step->stage->name" class="application-step-status" />
                        </div>
                        <p class="small text-secondary mt-2 mb-1">{{ $step->description }}</p>
                        <div class="small text-muted">
                            План: {{ optional($step->planned_end_date)->format('d.m.Y') }}
                            · Стоимость: {{ number_format($step->cost, 2, ',', ' ') }} ₽
                            @if($step->actual_end_date)
                                · Факт: {{ $step->actual_end_date->format('d.m.Y') }}
                            @endif
                        </div>
                        @if($step->revision_reason)
                            <div class="alert alert-warning mt-2 mb-2">Причина доработки: {{ $step->revision_reason }}</div>
                        @endif
                        @if($step->result_photo_urls)
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                @foreach($step->result_photo_urls as $photo)
                                    <a target="_blank" href="{{ asset($photo) }}">
<img class="application-photo" src="{{ asset($photo) }}" alt="Результат этапа">
</a>
                                @endforeach
                            </div>
                        @endif
                        @if($step->stage->name === 'На проверке')
                            <div class="application-step-actions mt-2">
                                <form method="post" action="{{ route('steps.confirm', $step) }}">
                                    @csrf
                                    <x-confirm-action id="confirm-step-{{ $step->id }}" label="Подтверждаю выполнение этапа" />
                                    <button class="btn btn-sm btn-success">Подтвердить этап</button>
                                </form>
                                <form method="post" action="{{ route('steps.revision', $step) }}" class="revision-form">
                                    @csrf
                                    <input class="form-control form-control-sm" name="revision_reason" placeholder="Причина доработки" required>
                                    <button class="btn btn-sm btn-outline-danger mt-1">Вернуть на доработку</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        @if($application->status->name === 'На проверке')
            <div class="simple-card mt-4">
                <h2 class="h5">Итоговая проверка заказа</h2>
                <p class="text-secondary">Все этапы завершены. Подтвердите результат или верните заказ на доработку.</p>
                <div class="d-flex flex-wrap gap-2">
                    <form method="post" action="{{ route('applications.confirm', $application) }}">
                        @csrf
                        <x-confirm-action id="confirm-order-{{ $application->id }}" label="Подтверждаю завершение заказа" />
                        <button class="btn btn-success">
<x-icon name="check" />Подтвердить завершение</button>
                    </form>
                    <form method="post" action="{{ route('applications.revision', $application) }}" class="revision-form">
                        @csrf
                        <input class="form-control form-control-sm" name="revision_reason" placeholder="Причина доработки" required>
                        <button class="btn btn-outline-danger mt-1">Вернуть на доработку</button>
                    </form>
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-5">
        <div class="simple-card">
            <h2 class="h5">Предложения исполнителей</h2>
            @forelse($application->proposals as $proposal)
                <div class="proposal-card">
                    <div class="d-flex justify-content-between gap-2">
                        <strong>{{ $proposal->executor->organization_name ?: $proposal->executor->surname . ' ' . $proposal->executor->name }}</strong>
                        <x-status-badge :status="$proposal->status" />
                    </div>
                    <p class="small text-muted mb-2">{{ $proposal->executor->city }} · {{ optional($proposal->sent_at)->format('d.m.Y H:i') }}</p>
                    <p class="mb-1">
<strong>{{ number_format($proposal->total_cost, 2, ',', ' ') }} ₽</strong> · {{ $proposal->estimated_duration }}</p>
                    <p class="small">{{ $proposal->work_description }}</p>
                    @if($proposal->comment)
                        <p class="small text-secondary">Комментарий: {{ $proposal->comment }}</p>
                    @endif
                    @if(!$application->is_blocked && $proposal->status === 'Ожидает рассмотрения' && in_array($application->status->name, ['Открыта', 'Выбор исполнителя'], true))
                        <div class="d-flex gap-2">
                            <form method="post" action="{{ route('proposals.accept', $proposal) }}">
                                @csrf
                                <x-confirm-action id="confirm-accept-proposal-{{ $proposal->id }}" label="Подтверждаю выбор этого исполнителя" />
                                <button class="btn btn-sm btn-primary">
<x-icon name="check" />Выбрать исполнителя</button>
                            </form>
                            <form method="post" action="{{ route('proposals.reject', $proposal) }}">
                                @csrf
                                <x-confirm-action id="confirm-reject-proposal-{{ $proposal->id }}" label="Подтверждаю отклонение предложения" />
                                <button class="btn btn-sm btn-outline-danger">
<x-icon name="close" />Отклонить</button>
                            </form>
                        </div>
                    @endif
                </div>
            @empty
                <p class="small text-muted">Предложений пока нет. Исполнители увидят заявку и смогут ответить.</p>
            @endforelse
        </div>

        <div class="simple-card mt-4">
            <h2 class="h5">История статусов</h2>
            <div class="history-list">
                @forelse($application->statusHistory as $history)
                    <div>
                        <strong>{{ $history->newStatus->name }}</strong>
                        <span>{{ $history->changed_at->format('d.m.Y H:i') }}</span>
                        @if($history->comment)
                            <p class="small text-muted mb-0">{{ $history->comment }}</p>
                        @endif
                    </div>
                @empty
                    <p class="small text-muted">История изменений будет отображаться здесь.</p>
                @endforelse
            </div>
        </div>

        @if($application->status->name === 'Завершена' && !$application->review)
            <div class="simple-card mt-4">
                <h2 class="h5">Оставить отзыв</h2>
                <form method="post" action="{{ route('reviews.store', $application) }}">
                    @csrf
                    <div class="mb-2">
                        <label class="form-label">Оценка</label>
                        <select class="form-select" name="rating" required>
                            <option value="">Выберите оценку</option>
                            @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}">{{ $i }} из 5</option>
                            @endfor
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Комментарий</label>
                        <textarea class="form-control" name="comment" rows="3" required>
</textarea>
                    </div>
                    <button class="btn btn-primary">
<x-icon name="check" />Опубликовать отзыв</button>
                </form>
            </div>
        @elseif($application->review)
            <div class="simple-card mt-4">
                <h2 class="h5">Ваш отзыв</h2>
                <div class="rating-line">@for($star = 1; $star <= $application->review->rating; $star++)<x-icon name="star-filled" />@endfor</div>
                <p>{{ $application->review->comment }}</p>
            </div>
        @endif
    </div>
</div>
@endsection
