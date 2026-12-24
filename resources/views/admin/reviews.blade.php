@extends('layout.app')
@section('title', 'Отзывы — Администратор')
@section('content')
<div class="page-heading">
    <span class="eyebrow">Администрирование</span>
    <h1>Отзывы</h1>
</div>

<form method="get" class="filter-panel mb-4">
    <div class="row g-2">
        <div class="col-md-2">
            <select class="form-select" name="rating">
                <option value="">Любая оценка</option>
                @for($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" @selected(request('rating') == $i)>{{ $i }}</option>
                @endfor
            </select>
        </div>
        <div class="col-md-4">
            <input class="form-control" name="executor" value="{{ request('executor') }}" placeholder="Логин исполнителя">
        </div>
        <div class="col-md-3">
            <input class="form-control" type="date" name="date" value="{{ request('date') }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary">
<x-icon name="search" />Найти</button>
        </div>
    </div>
</form>

<div class="row g-3">
    @forelse($reviews as $review)
        <div class="col-12">
            <div class="simple-card">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <div>
                        <strong>{{ $review->executor->surname }} {{ $review->executor->name }}</strong>
                        <div class="rating-line">@for($star = 1; $star <= 5; $star++)<x-icon name="{{ $star <= $review->rating ? 'star-filled' : 'star-empty' }}" />@endfor</div>
                    </div>
                    <x-status-badge :status="$review->is_hidden ? 'Скрыт' : 'Опубликован'" />
                </div>
                <p class="mt-2">{{ $review->comment }}</p>
                <p class="small text-muted mb-2">
                    Заказчик: {{ $review->customer->surname }} · {{ optional($review->published_at)->format('d.m.Y') }} · Заявка #{{ $review->application_id }}
                </p>
                <form method="post" action="{{ route('admin.reviews.toggle', $review) }}" class="d-flex flex-wrap gap-2">
                    @csrf
                    @if(!$review->is_hidden)
                        <input class="form-control form-control-sm review-reason" name="hidden_reason" placeholder="Причина скрытия" required>
                        <x-confirm-action id="confirm-review-{{ $review->id }}" label="Подтверждаю скрытие отзыва" />
                        <button class="btn btn-sm btn-outline-danger">
<x-icon name="close" />Скрыть отзыв</button>
                    @else
                        <x-confirm-action id="confirm-review-{{ $review->id }}" label="Подтверждаю восстановление отзыва" />
                        <button class="btn btn-sm btn-outline-success">
<x-icon name="check" />Восстановить отзыв</button>
                    @endif
                </form>
                @if($review->hidden_reason)
                    <p class="small text-muted mt-2 mb-0">Причина скрытия: {{ $review->hidden_reason }}</p>
                @endif
            </div>
        </div>
    @empty
        <div class="col-12">
<div class="empty-state">Отзывы не найдены.</div>
</div>
    @endforelse
</div>
<div class="mt-4">{{ $reviews->links() }}</div>
@endsection
