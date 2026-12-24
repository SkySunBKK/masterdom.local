@extends('layout.app')
@section('title', 'Администрирование — МастерДом')
@section('content')
<div class="page-heading">
    <span class="eyebrow">Панель администратора</span>
    <h1>Статистика платформы</h1>
    <p class="text-secondary">Обзор работы МастерДом и управление основными разделами.</p>
</div>

<form method="get" class="filter-panel mb-4">
    <div class="row align-items-end g-2">
        <div class="col-md-4">
            <label class="form-label">Период</label>
            <select class="form-select" name="period">
                <option value="all" @selected($period === 'all')>Весь период</option>
                <option value="month" @selected($period === 'month')>Текущий месяц</option>
                <option value="3months" @selected($period === '3months')>Последние 3 месяца</option>
                <option value="6months" @selected($period === '6months')>Последние 6 месяцев</option>
                <option value="year" @selected($period === 'year')>Текущий год</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">
<x-icon name="search" />Показать</button>
        </div>
    </div>
</form>

<div class="row g-3 stats-grid">
    @foreach([
        ['Заказчики', $stats['customers']],
        ['Исполнители', $stats['executors']],
        ['Одобрено исполнителей', $stats['approved_executors']],
        ['Все заявки', $stats['applications']],
        ['Открытые заявки', $stats['open_applications']],
        ['Активные заказы', $stats['active_orders']],
        ['Завершённые заказы', $stats['completed_orders']],
        ['Отменённые заказы', $stats['cancelled_orders']],
        ['Средний рейтинг', $stats['average_rating'] . ' / 5'],
    ] as $stat)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="stat-card">
                <span>{{ $stat[0] }}</span>
                <strong>{{ $stat[1] }}</strong>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-4 mt-1">
    <div class="col-lg-6">
        <div class="simple-card h-100">
            <h2 class="h5">Заявки по статусам</h2>
            @php($maxStatusCount = max(1, (int) $statusStats->max('applications_count')))
            <div class="category-chart">
                @forelse($statusStats as $status)
                    <div class="chart-row">
                        <div class="d-flex justify-content-between align-items-center gap-2 small">
                            <x-status-badge :status="$status->name" />
                            <strong>{{ $status->applications_count }}</strong>
                        </div>
                        <progress max="{{ $maxStatusCount }}" value="{{ $status->applications_count }}">
</progress>
                    </div>
                @empty
                    <p class="text-muted">Данных пока недостаточно.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="simple-card h-100">
            <h2 class="h5">Популярные категории</h2>
            @php($maxCount = max(1, (int) $popularCategories->max('completed_count')))
            <div class="category-chart">
                @forelse($popularCategories as $category)
                    <div class="chart-row">
                        <div class="d-flex justify-content-between small">
                            <strong>{{ $category->name }}</strong>
                            <span>{{ $category->completed_count }}</span>
                        </div>
                        <progress max="{{ $maxCount }}" value="{{ $category->completed_count }}">
</progress>
                    </div>
                @empty
                    <p class="text-muted">Данных пока недостаточно.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="admin-links mt-4">
    <a href="{{ route('admin.users') }}">Пользователи</a>
    <a href="{{ route('admin.executors') }}">Модерация исполнителей</a>
    <a href="{{ route('admin.categories') }}">Категории и услуги</a>
    <a href="{{ route('admin.applications') }}">Заявки</a>
    <a href="{{ route('admin.reviews') }}">Отзывы</a>
    <a href="{{ route('admin.appeals') }}">Обращения</a>
</div>
@endsection
