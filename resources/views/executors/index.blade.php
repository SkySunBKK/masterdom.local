@extends('layout.app')
@section('title', 'Исполнители — МастерДом')
@section('content')
<div class="page-heading">
    <span class="eyebrow">Специалисты</span>
    <h1>Исполнители</h1>
    <p>Профили специалистов, прошедших модерацию. Сравните опыт, рейтинг и стоимость услуг.</p>
</div>

<form method="get" action="{{ route('executors.index') }}" class="filter-panel mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Категория</label>
            <select name="category_id" class="form-select">
                <option value="">Все категории</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Город</label>
            <input class="form-control" name="city" value="{{ request('city') }}" placeholder="Город">
        </div>
        <div class="col-md-2">
            <label class="form-label">Рейтинг от</label>
            <select class="form-select" name="rating">
                <option value="">Любой</option>
                @foreach([3,4,4.5] as $rating)
                    <option value="{{ $rating }}" @selected(request('rating') == $rating)>{{ $rating }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-1">
            <label class="form-label">От, ₽</label>
            <input class="form-control" name="price_min" type="number" min="0" value="{{ request('price_min') }}">
        </div>
        <div class="col-md-1">
            <label class="form-label">До, ₽</label>
            <input class="form-control" name="price_max" type="number" min="0" value="{{ request('price_max') }}">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100" type="submit">
<x-icon name="search" />Найти</button>
        </div>
    </div>
</form>

<div class="row g-3 executor-list-grid">
    @forelse($executors as $executor)
        <div class="col-md-6 col-lg-4">
            <article class="executor-card executor-list-card h-100">
                <div class="executor-card-top">
                    @if($executor->profile?->avatar_url)
                        <img class="executor-avatar" src="{{ asset($executor->profile->avatar_url) }}" alt="Фото исполнителя">
                    @else
                        <span class="executor-avatar avatar-placeholder">{{ mb_substr($executor->name, 0, 1) }}</span>
                    @endif
                    <span class="executor-city">{{ $executor->city }}</span>
                </div>
                <h2>{{ $executor->organization_name ?: trim($executor->surname . ' ' . $executor->name) }}</h2>
                <p class="executor-card-description">{{ Str::limit($executor->profile->description, 130) }}</p>
                <div class="rating-line">
                    <x-icon name="star-filled" />{{ number_format($executor->average_rating ?? 0, 1) }}
                    <span>{{ $executor->completed_orders_count }} завершённых заказов</span>
                </div>
                <div class="executor-service-tags">
                    @foreach($executor->services->where('is_active', true)->take(3) as $service)
                        <span class="badge text-bg-light">{{ $service->serviceType->name }} · от {{ number_format($service->min_price, 0, ',', ' ') }} ₽</span>
                    @endforeach
                </div>
                <a class="btn btn-outline-primary w-100 executor-card-button" href="{{ route('executors.show', $executor) }}">Посмотреть профиль</a>
            </article>
        </div>
    @empty
        <div class="col-12">
<div class="empty-state">Исполнители не найдены.</div>
</div>
    @endforelse
</div>
<div class="mt-4">{{ $executors->links() }}</div>
@endsection
