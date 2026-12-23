@extends('layout.app')
@section('title', 'МастерДом — найдите мастера для вашего дома')
@section('body_class', 'home-page')
@section('main_class', 'home-main')
@section('content')
    <section class="hero-section" aria-labelledby="home-hero-title">
        <div class="hero-panel">

            <div class="hero-eyebrow">
                Ремонт и строительство
            </div>

            <h1 class="hero-title" id="home-hero-title">
                <span>Ремонт и</span>
                <span class="brand-highlight">строительство</span>
            </h1>

            <p class="hero-description">
                Найдите надёжного специалиста, сравните предложения
                и спокойно следите за ходом работ — от первой заявки
                до готового результата.
            </p>

            <div class="hero-panel-actions">
                <a href="#home-service-search"
                   class="btn btn-primary hero-action">
                    Найти исполнителя
                    <x-icon name="arrow-circle-right" />
                </a>
            </div>

        </div>
    </section>

<div class="home-search-collapse" id="home-service-search">
    <form action="{{ route('services.index') }}" method="get" class="hero-search" aria-label="Поиск услуг">
        <div class="hero-search-field">
            <label for="home-service-name">Какая работа нужна?</label>
            <input id="home-service-name" type="search" name="name" value="{{ request('name') }}" placeholder="Например, ремонт ванной">
        </div>
        <div class="hero-search-field">
            <label for="home-category">Категория</label>
            <select id="home-category" name="category_id">
                <option value="">Все категории</option>
                @foreach($searchCategories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="hero-search-field">
            <label for="home-city">Город</label>
            <input id="home-city" name="city" value="{{ request('city') }}" placeholder="Ваш город">
        </div>
        <div class="hero-search-field hero-search-field--keywords">
            <label for="home-keywords">Уточнение</label>
            <input id="home-keywords" name="keywords" value="{{ request('keywords') }}" placeholder="Что важно учесть">
        </div>
        <button class="btn btn-primary hero-search-submit" type="submit"><x-icon name="search" />Найти</button>
    </form>
</div>

<div class="home-content">
    <section class="home-section">
        <div class="section-heading">
            <h2 class="section-title">Популярные категории</h2>
        </div>
        <div class="home-category-grid">
            @forelse($categories as $category)
                <a class="category-card" href="{{ route('services.index', ['category_id' => $category->id]) }}">
                    <div class="category-card-media">
                        @if($category->image_url)
                            <img class="category-card-image"
                                 src="{{ asset($category->image_url) }}"
                                 alt="{{ $category->name }}"
                                 loading="lazy">
                        @else
                            <div class="category-card-placeholder">
                                <x-icon name="service" class="category-card-icon" />
                            </div>
                        @endif
                    </div>

                    <div class="category-card-content">
                        <h3>{{ $category->name }}</h3>

                        <p>{{ Str::limit($category->description ?: 'Подберите подходящего специалиста для ваших задач.', 72) }}</p>

                        <div class="category-card-footer">
        <span class="category-card-count">
            {{ $category->completed_count }} завершённых заказов
        </span>
                            <span class="category-card-arrow" aria-hidden="true">
            <x-icon name="arrow-right" />
        </span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="empty-state">Категории пока не добавлены.</div>
            @endforelse
        </div>
        <div class="section-action">
            <a href="{{ route('services.index') }}" class="btn btn-primary">Посмотреть услуги <x-icon name="arrow-right" /></a>
        </div>
    </section>

    <section class="home-section">
        <div class="section-heading">
            <h2 class="section-title">Популярные исполнители</h2>
        </div>
        <div class="home-executor-grid">
            @forelse($executors as $executor)
                <a class="executor-card" href="{{ route('executors.show', $executor) }}">
                    <div class="executor-card-top">
                        @if($executor->profile?->avatar_url)
                            <img class="executor-avatar"
                                 src="{{ asset($executor->profile->avatar_url) }}"
                                 alt="Фото исполнителя"
                                 loading="lazy">
                        @else
                            <span class="executor-avatar avatar-placeholder">{{ mb_substr($executor->name, 0, 1) }}</span>
                        @endif
                        <span class="executor-city">{{ $executor->city }}</span>
                    </div>

                    <h3>{{ $executor->organization_name ?: trim($executor->surname . ' ' . $executor->name) }}</h3>

                    <div class="executor-card-footer">
                        <div class="rating-line">
                            <x-icon name="star-filled" />
                            {{ number_format($executor->average_rating ?? 0, 1) }}
                            <span>{{ $executor->completed_orders_count }} завершённых заказов</span>
                        </div>
                        <span class="executor-card-arrow" aria-hidden="true">
                    <x-icon name="arrow-right" />
                </span>
                    </div>
                </a>
            @empty
                <div class="empty-state">Пока нет исполнителей с одобренными профилями.</div>
            @endforelse
        </div>
        <div class="section-action">
            <a href="{{ route('executors.index') }}" class="btn btn-primary">Все исполнители <x-icon name="arrow-right" /></a>
        </div>
    </section>

    <section class="home-section">
        <div class="section-heading">
            <h2 class="section-title">Последние заявки</h2>
        </div>
        <div class="home-application-grid">
            @forelse($applications as $application)
                <article class="home-application-card">
                    <div class="home-application-meta">
                        <span class="category-label">{{ $application->category->name }}</span>
                        <time datetime="{{ $application->created_at->toDateString() }}">{{ $application->created_at->format('d.m.Y') }}</time>
                    </div>
                    <h3>{{ $application->title }}</h3>
                    <p>{{ Str::limit($application->description, 112) }}</p>
                    <div class="home-application-bottom">
                        <span>{{ $application->city }} · {{ $application->subcategory->name }}</span>
                        <strong>{{ number_format($application->budget_min, 0, ',', ' ') }}–{{ number_format($application->budget_max, 0, ',', ' ') }} ₽</strong>
                    </div>
                </article>
            @empty
                <div class="empty-state">Новых заявок пока нет.</div>
            @endforelse
        </div>
    </section>

    <section class="home-section benefits-section">
        <div class="section-heading">
            <h2 class="section-title">Всё важное — в одном месте</h2>
        </div>
        <div class="benefit-grid">
            <article class="benefit-card"><span class="benefit-number">01</span><h3>Выбор без спешки</h3><p>Сравнивайте стоимость, сроки и отзывы нескольких исполнителей до принятия решения.</p></article>
            <article class="benefit-card"><span class="benefit-number">02</span><h3>Понятные этапы</h3><p>Исполнитель делит работу на этапы, а вы подтверждаете результат каждого.</p></article>
            <article class="benefit-card"><span class="benefit-number">03</span><h3>Вся история рядом</h3><p>Заявки, предложения, сообщения и уведомления хранятся в личном кабинете.</p></article>
        </div>
    </section>

    <section class="home-section how-preview">
        <div class="how-preview-copy">
            <h2 class="section-title">От задачи до готового результата</h2>
            <p>Создайте заявку, выберите мастера, согласуйте стоимость и следите за ходом работ. После завершения оставьте отзыв.</p>
        </div>
        <div class="section-action">
            <a href="{{ route('how') }}" class="btn btn-primary">Как это работает <x-icon name="arrow-right" /></a>
        </div>
    </section>
</div>
@endsection
