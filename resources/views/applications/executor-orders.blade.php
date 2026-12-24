@extends('layout.app')
@section('title', 'Мои заказы — МастерДом')
@section('content')
    <div class="page-heading">
        <span class="eyebrow">Личный кабинет исполнителя</span>
        <h1>Мои заказы</h1>
        <p class="text-secondary">Создавайте этапы, обновляйте их статус и отправляйте заказчику на проверку.</p>
    </div>

    @forelse($proposals as $proposal)
        @php($application = $proposal->application)
        @php($isWorking = $application->status->name === 'В работе')
        <div class="simple-card mb-4 executor-order-card">
            <div class="executor-order-heading">
                <div class="executor-order-heading-main">
                    <h2 class="h4">{{ $application->title }}</h2>
                    <p class="small text-muted mb-0">
                        {{ $application->city }} · Заказчик: {{ $application->customer->surname }} {{ $application->customer->name }}
                        · {{ $application->customer->phone }} · {{ $application->customer->email }}
                    </p>
                    <p class="small text-muted">Адрес выполнения работ: {{ $application->address }}</p>
                </div>
                <x-status-badge :status="$application->status->name" class="executor-order-status" />
            </div>
            <p class="mt-2">{{ $application->description }}</p>
            <p class="fw-semibold">Согласованная стоимость: {{ number_format($proposal->total_cost, 2, ',', ' ') }} ₽ · Срок: {{ $proposal->estimated_duration }}</p>

            <h3 class="h5 mt-4">Этапы работ</h3>
            @forelse($application->steps as $step)
                <div class="step-item">
                    <div class="executor-step-heading">
                        <strong>{{ $step->title }}</strong>
                        <x-status-badge :status="$step->stage->name" class="executor-step-status" />
                    </div>
                    <p class="small text-secondary mb-1">{{ $step->description }}</p>
                    <p class="small text-muted">
                        План: {{ optional($step->planned_end_date)->format('d.m.Y') }}
                        · {{ number_format($step->cost, 2, ',', ' ') }} ₽
                        @if($step->actual_end_date)
                            · Факт: {{ $step->actual_end_date->format('d.m.Y') }}
                        @endif
                    </p>
                    @if($step->revision_reason)
                        <div class="alert alert-warning mt-2">Замечание: {{ $step->revision_reason }}</div>
                    @endif
                    @if($step->result_photo_urls)
                        <div class="d-flex flex-wrap gap-2 mt-2">
                            @foreach($step->result_photo_urls as $photo)
                                <a target="_blank" href="{{ asset($photo) }}">
<img class="application-photo" src="{{ asset($photo) }}" alt="Фото результата">
</a>
                            @endforeach
                        </div>
                    @endif

                    @if($isWorking)
                        <div class="executor-step-actions">
                            @if(in_array($step->stage->name, ['Запланирован', 'На доработке'], true))
                                <form method="post" action="{{ route('steps.start', $step) }}" class="executor-step-action-form executor-step-action-form--simple">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-primary">
<x-icon name="arrow-right" />Начать этап</button>
                                </form>
                            @endif
                            @if(in_array($step->stage->name, ['Запланирован', 'В работе', 'На доработке'], true))
                                <form method="post" action="{{ route('steps.submit', $step) }}" class="executor-step-action-form">
                                    @csrf
                                    <x-confirm-action id="confirm-step-submit-{{ $step->id }}" label="Подтверждаю отправку этапа на проверку" />
                                    <button class="btn btn-sm btn-success">
<x-icon name="check" />Отправить на проверку</button>
                                </form>
                                <details class="mt-2">
                                    <summary class="small text-link">Изменить этап / добавить фото</summary>
                                    <form method="post" action="{{ route('steps.update', $step) }}" enctype="multipart/form-data" class="mt-2">
                                        @csrf
                                        <div class="row g-2">
                                            <div class="col-md-4">
                                                <input class="form-control" name="title" value="{{ $step->title }}" required>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-control" type="date" name="planned_end_date" value="{{ optional($step->planned_end_date)->format('Y-m-d') }}" required>
                                            </div>
                                            <div class="col-md-2">
                                                <input class="form-control" type="number" step="0.01" min="0" name="cost" value="{{ $step->cost }}" required>
                                            </div>
                                            <div class="col-md-3">
                                                <input class="form-control" type="file" name="photos[]" accept=".jpg,.jpeg,.png,.webp" multiple>
                                            </div>
                                            <div class="col-12">
                                                <textarea class="form-control" name="description" rows="2">{{ $step->description }}</textarea>
                                            </div>
                                            <div class="col-12">
                                                <button class="btn btn-sm btn-outline-primary">
<x-icon name="check" />Сохранить этап</button>
                                            </div>
                                        </div>
                                    </form>
                                </details>
                            @endif
                        </div>
                    @endif
                </div>
            @empty
                <p class="text-muted">Этапы ещё не созданы.</p>
            @endforelse

            @if($isWorking)
                <div class="simple-card mt-3">
                    <h3 class="h5">Добавить этап</h3>
                    <form method="post" action="{{ route('steps.store', $application) }}">
                        @csrf
                        <div class="row g-2">
                            <div class="col-md-4">
                                <label class="form-label">Название этапа</label>
                                <input class="form-control" name="title" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Плановая дата завершения</label>
                                <input class="form-control" type="date" name="planned_end_date" min="{{ now()->toDateString() }}" required>
                            </div>
                            <div class="col-md-2">
                                <label class="form-label">Стоимость, ₽</label>
                                <input class="form-control" type="number" step="0.01" min="0" name="cost" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Описание</label>
                                <textarea class="form-control" name="description" rows="2">
</textarea>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-outline-primary">
<x-icon name="plus" />Добавить этап</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="mt-3">
                    <form method="post" action="{{ route('applications.submit', $application) }}">
                        @csrf
                        <x-confirm-action id="confirm-order-submit-{{ $application->id }}" label="Подтверждаю отправку всего заказа на проверку" />
                        <button class="btn btn-primary">
<x-icon name="check" />Отправить заказ на проверку</button>
                    </form>
                </div>
            @endif

            @if($application->status->name === 'На проверке')
                <div class="alert alert-info mt-3 mb-0">Заказ отправлен заказчику на итоговую проверку. Дождитесь подтверждения или замечаний.</div>
            @endif
        </div>
    @empty
        <div class="empty-state">У вас пока нет заказов с принятыми предложениями.</div>
    @endforelse
    <div class="mt-4">{{ $proposals->links() }}</div>
@endsection
