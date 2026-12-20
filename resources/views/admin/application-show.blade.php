@extends('layout.app')
@section('title', 'Заявка #' . $application->id . ' — Администратор')
@section('content')
<div class="page-heading">
    <a href="{{ route('admin.applications') }}" class="text-link"><x-icon name="arrow-left" class="icon-before" /> Все заявки</a>
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mt-3">
        <div><span class="eyebrow">Заявка #{{ $application->id }}</span><h1>{{ $application->title }}</h1><p class="text-secondary mb-0">{{ $application->category->name }} / {{ $application->subcategory->name }} · {{ $application->created_at->format('d.m.Y H:i') }}</p></div>
        <span class="badge text-bg-warning status-large">{{ $application->status->name }}</span>
    </div>
</div>
<div class="row g-4">
    <div class="col-lg-7">
        <div class="simple-card">
            <h2 class="h5">Информация о заявке</h2>
            <p>{{ $application->description }}</p>
            <div class="row g-2 small">
                <div class="col-md-6"><strong>Заказчик:</strong> {{ $application->customer->surname }} {{ $application->customer->name }} ({{ $application->customer->login }})</div>
                <div class="col-md-6"><strong>Телефон:</strong> {{ $application->customer->phone }}</div>
                <div class="col-md-6"><strong>Город:</strong> {{ $application->city }}</div>
                <div class="col-md-6"><strong>Адрес:</strong> {{ $application->address }}</div>
                <div class="col-md-6"><strong>Плановые даты:</strong> {{ optional($application->desired_start_date)->format('d.m.Y') }} – {{ optional($application->planned_end_date)->format('d.m.Y') }}</div>
                <div class="col-md-6"><strong>Бюджет:</strong> {{ number_format($application->budget_min, 0, ',', ' ') }} – {{ number_format($application->budget_max, 0, ',', ' ') }} ₽</div>
            </div>
            @if($application->photo_urls)
                <div class="d-flex flex-wrap gap-2 mt-3">@foreach($application->photo_urls as $photo)<a href="{{ asset($photo) }}" target="_blank"><img class="application-photo" src="{{ asset($photo) }}" alt="Фото объекта"></a>@endforeach</div>
            @endif
            @if($application->is_blocked)<div class="alert alert-danger mt-3 mb-0">Заявка заблокирована: {{ $application->block_reason }}</div>@endif
        </div>
        <div class="simple-card mt-4">
            <h2 class="h5">Этапы выполнения</h2>
            @forelse($application->steps as $step)
                <div class="step-item">
                    <div class="d-flex justify-content-between gap-2 flex-wrap"><strong>{{ $step->title }}</strong><span class="badge text-bg-light">{{ $step->stage->name }}</span></div>
                    <p class="small mt-2 mb-1">{{ $step->description }}</p>
                    <p class="small text-muted mb-1">План: {{ optional($step->planned_end_date)->format('d.m.Y') }} · Факт: {{ optional($step->actual_end_date)->format('d.m.Y') }} · {{ number_format($step->cost, 2, ',', ' ') }} ₽</p>
                    @if($step->revision_reason)<p class="small text-danger mb-0">Причина доработки: {{ $step->revision_reason }}</p>@endif
                    @if($step->result_photo_urls)<div class="d-flex flex-wrap gap-2 mt-2">@foreach($step->result_photo_urls as $photo)<a href="{{ asset($photo) }}" target="_blank"><img class="application-photo" src="{{ asset($photo) }}" alt="Фото результата"></a>@endforeach</div>@endif
                </div>
            @empty
                <p class="text-muted small">Этапы ещё не созданы.</p>
            @endforelse
        </div>
        <div class="simple-card mt-4">
            <h2 class="h5">История изменения статусов</h2>
            <div class="history-list">
                @forelse($application->statusHistory as $history)
                    <div><strong>{{ $history->newStatus->name }}</strong><span>{{ $history->changed_at->format('d.m.Y H:i') }}</span><p class="small text-muted mb-0">{{ $history->changedBy?->login ?? 'Система' }} · {{ $history->comment }}</p></div>
                @empty
                    <p class="text-muted small">История пока отсутствует.</p>
                @endforelse
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="simple-card">
            <h2 class="h5">Предложения исполнителей</h2>
            @forelse($application->proposals as $proposal)
                <div class="proposal-card">
                    <strong>{{ $proposal->executor->organization_name ?: $proposal->executor->surname . ' ' . $proposal->executor->name }}</strong>
                    <span class="badge text-bg-light ms-1">{{ $proposal->status }}</span>
                    <p class="small text-muted mt-2 mb-1">{{ $proposal->executor->city }} · {{ $proposal->executor->login }}</p>
                    <p class="fw-semibold mb-1">{{ number_format($proposal->total_cost, 2, ',', ' ') }} ₽ · {{ $proposal->estimated_duration }}</p>
                    <p class="small mb-1">{{ $proposal->work_description }}</p>
                    @if($proposal->comment)<p class="small text-secondary mb-0">{{ $proposal->comment }}</p>@endif
                </div>
            @empty
                <p class="text-muted small">Предложений пока нет.</p>
            @endforelse
        </div>
        @if($application->review)
            <div class="simple-card mt-4"><h2 class="h5">Отзыв</h2><div class="rating-line">@for($star = 1; $star <= $application->review->rating; $star++)<x-icon name="star-filled" />@endfor</div><p>{{ $application->review->comment }}</p><p class="small text-muted mb-0">Исполнитель: {{ $application->review->executor->login }} · {{ $application->review->is_hidden ? 'Скрыт' : 'Опубликован' }}</p></div>
        @endif
    </div>
</div>
@endsection
