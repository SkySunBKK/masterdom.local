@extends('layout.app')
@section('title', 'МастерДом — найдите мастера для вашего дома')
@section('content')
<section class="hero-section mt-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <span class="eyebrow">Надёжные специалисты рядом</span>
            <h1 class="display-5 fw-bold mt-2">Ремонт и строительство <span class="brand-highlight">без лишних хлопот</span></h1>
            <p class="lead text-secondary mt-3">Найдите проверенного мастера, сравните предложения и контролируйте каждый этап работ в одном месте.</p>

            <form action="{{ route('services.index') }}" method="get" class="search-panel mt-4">
                <div class="row g-2">
                    <div class="col-md-4">
                        <input class="form-control" type="search" name="name" placeholder="Название услуги" value="{{ request('name') }}">
                    </div>
                    <div class="col-md-4">
                        <select class="form-select" name="category_id">
                            <option value="">Все категории</option>
                            @foreach($searchCategories as $category)
                                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <input class="form-control" name="city" placeholder="Город" value="{{ request('city') }}">
                    </div>
                    <div class="col-md-9">
                        <input class="form-control" name="keywords" placeholder="Ключевые слова: например, укладка плитки" value="{{ request('keywords') }}">
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-primary w-100" type="submit"><x-icon name="search" />Найти услуги</button>
                    </div>
                </div>
            </form>
        </div>
        <div class="col-lg-5">
            <div class="hero-card">
                <div class="hero-card-icon"><x-icon name="brand-mark" class="icon-slot--large" /></div>
                <h2 class="h4">Ваш дом в надёжных руках</h2>
                <p class="mb-0 text-secondary">Понятные условия, реальные отзывы и прозрачный контроль выполнения заказа.</p>
                <div class="hero-card-stats mt-4">
                    <div><strong>4 шага</strong><span>от заявки до результата</span></div>
                    <div><strong>1 кабинет</strong><span>для всех этапов заказа</span></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section-block">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
        <div>
            <span class="eyebrow">Выберите направление</span>
            <h2 class="section-title">Популярные категории</h2>
        </div>
        <a class="text-link" href="{{ route('services.index') }}">Все услуги <x-icon name="arrow-right" class="icon-after" /></a>
    </div>
    <div class="row g-3">
        @forelse($categories as $category)
            <div class="col-sm-6 col-lg-3">
                <a class="category-card" href="{{ route('services.index', ['category_id' => $category->id]) }}">
                    @if($category->image_url)
                        <img class="category-card-image" src="{{ asset($category->image_url) }}" alt="{{ $category->name }}">
                    @else
                        <div class="category-card-icon"><x-icon name="category" class="icon-slot--large" /></div>
                    @endif
                    <h3 class="h5">{{ $category->name }}</h3>
                    <p class="text-secondary small mb-2">{{ $category->description }}</p>
                    <span class="small text-muted">{{ $category->completed_count }} завершённых заказов</span>
                </a>
            </div>
        @empty
            <div class="col-12"><p class="text-muted">Категории пока не добавлены.</p></div>
        @endforelse
    </div>
</section>

<section class="section-block">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
        <div>
            <span class="eyebrow">Профессионалы платформы</span>
            <h2 class="section-title">Популярные исполнители</h2>
        </div>
        <a class="text-link" href="{{ route('executors.index') }}">Все исполнители <x-icon name="arrow-right" class="icon-after" /></a>
    </div>
    <div class="row g-3">
        @forelse($executors as $executor)
            <div class="col-md-6 col-lg-3">
                <div class="executor-card h-100">
                    @if($executor->profile?->avatar_url)
                        <img class="executor-avatar" src="{{ asset($executor->profile->avatar_url) }}" alt="Фото исполнителя">
                    @else
                        <div class="executor-avatar avatar-placeholder">{{ mb_substr($executor->name, 0, 1) }}</div>
                    @endif
                    <h3 class="h5 mt-3">{{ $executor->organization_name ?: trim($executor->surname . ' ' . $executor->name) }}</h3>
                    <p class="text-muted small mb-2">{{ $executor->city }}</p>
                    <div class="rating-line"><x-icon name="star-filled" /> {{ number_format($executor->average_rating ?? 0, 1) }} <span class="text-muted">· {{ $executor->completed_orders_count }} заказов</span></div>
                    <a class="btn btn-outline-primary w-100 mt-3" href="{{ route('executors.show', $executor) }}">Профиль</a>
                </div>
            </div>
        @empty
            <div class="col-12"><p class="text-muted">Пока нет исполнителей с одобренными профилями.</p></div>
        @endforelse
    </div>
</section>

<section class="section-block">
    <div class="d-flex justify-content-between align-items-end flex-wrap gap-2 mb-3">
        <div>
            <span class="eyebrow">Новые возможности</span>
            <h2 class="section-title">Последние заявки</h2>
        </div>
        <a class="text-link" href="{{ route('executors.index') }}">Найти исполнителя <x-icon name="arrow-right" class="icon-after" /></a>
    </div>
    <div class="row g-3">
        @forelse($applications as $application)
            <div class="col-md-6 col-lg-4">
                <div class="simple-card h-100">
                    <div class="d-flex justify-content-between gap-2">
                        <span class="badge text-bg-light">{{ $application->category->name }}</span>
                        <span class="small text-muted">{{ $application->created_at->format('d.m.Y') }}</span>
                    </div>
                    <h3 class="h5 mt-3">{{ $application->title }}</h3>
                    <p class="text-secondary small">{{ Str::limit($application->description, 120) }}</p>
                    <div class="small text-muted">{{ $application->city }} · {{ $application->subcategory->name }}</div>
                    <p class="fw-semibold mt-3 mb-0">{{ number_format($application->budget_min, 0, ',', ' ') }} – {{ number_format($application->budget_max, 0, ',', ' ') }} ₽</p>
                </div>
            </div>
        @empty
            <div class="col-12"><p class="text-muted">Новых заявок пока нет.</p></div>
        @endforelse
    </div>
</section>

<section class="section-block benefits-section">
    <span class="eyebrow">Почему МастерДом</span>
    <h2 class="section-title">Сервис, который помогает договориться</h2>
    <div class="row g-3 mt-2">
        <div class="col-md-4">
            <div class="benefit-card">
                <strong>01</strong>
                <h3 class="h5">Выбор без спешки</h3>
                <p>Сравнивайте стоимость, сроки и отзывы нескольких исполнителей.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="benefit-card">
                <strong>02</strong>
                <h3 class="h5">Понятные этапы</h3>
                <p>Исполнитель разбивает работу на этапы, а вы подтверждаете результат каждого.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="benefit-card">
                <strong>03</strong>
                <h3 class="h5">История в кабинете</h3>
                <p>Заявки, предложения, сообщения и уведомления хранятся в одном месте.</p>
            </div>
        </div>
    </div>
</section>

<section class="section-block how-preview">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <span class="eyebrow">Всего несколько шагов</span>
            <h2 class="section-title">От задачи до готового результата</h2>
            <p class="text-secondary">Создайте заявку, выберите мастера, согласуйте стоимость и следите за ходом работ. После завершения оставьте отзыв.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a href="{{ route('how') }}" class="btn btn-primary">Как это работает <x-icon name="arrow-right" class="icon-after" /></a>
        </div>
    </div>
</section>
@endsection
