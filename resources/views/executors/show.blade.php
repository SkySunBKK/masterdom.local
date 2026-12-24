@extends('layout.app')
@section('title', ($executor->organization_name ?: $executor->surname . ' ' . $executor->name) . ' — МастерДом')
@section('content')
<div class="executor-public-page">
<div class="page-heading">
<a href="{{ route('executors.index') }}" class="text-link">
<x-icon name="arrow-left" class="icon-before" /> К списку исполнителей</a>
</div>
<div class="profile-public-card mb-4">
<div class="row g-4 align-items-center">
<div class="col-md-3 text-center">
@if($executor->profile->avatar_url)<img class="public-avatar" src="{{ asset($executor->profile->avatar_url) }}" alt="Фото исполнителя">
@else<div class="public-avatar avatar-placeholder mx-auto">{{ mb_substr($executor->name, 0, 1) }}</div>
@endif</div>
<div class="col-md-9">
<span class="eyebrow">Проверенный исполнитель</span>
<h1>{{ $executor->organization_name ?: trim($executor->surname . ' ' . $executor->name . ' ' . $executor->patronymic) }}</h1>
<p class="text-secondary">{{ $executor->city }}</p>
<p>{{ $executor->profile->description }}</p>
<div class="rating-line">
<x-icon name="star-filled" /> {{ number_format($rating ?? 0, 1) }} · {{ $reviews->total() }} отзывов · {{ $completedOrders }} завершённых заказов</div>
<div class="mt-3">
<strong>Телефон:</strong> {{ $executor->phone }} <span class="mx-2">·</span>
<strong>Почта:</strong> {{ $executor->email }}</div>
</div>
</div>
</div>
<section class="section-block">
<h2 class="section-title">Предлагаемые услуги</h2>
<div class="row g-3">
@forelse($executor->services->where('is_active', true)->where('moderation_status', 'approved') as $service)<div class="col-md-6 col-lg-4">
<div class="service-card p-3 h-100">
@if($service->image_url)<img class="service-image mb-3" src="{{ asset($service->image_url) }}" alt="{{ $service->serviceType->name }}">
@endif<h3 class="h5">{{ $service->serviceType->name }}</h3>
<p class="small text-secondary">{{ $service->description }}</p>
<strong>от {{ number_format($service->min_price, 0, ',', ' ') }} ₽ / {{ $service->unit }}</strong>
</div>
</div>
@empty<div class="col-12">
<p class="text-muted">Список услуг пока не заполнен.</p>
</div>
@endforelse</div>
</section>
<section class="section-block">
<h2 class="section-title">Портфолио</h2>
<div class="row g-3">
@forelse($executor->profile->portfolio as $item)<div class="col-6 col-md-4 col-lg-3">
<div class="portfolio-card">
<img src="{{ asset($item->image_url) }}" alt="Работа исполнителя">
@if($item->description)<p class="small p-2 mb-0">{{ $item->description }}</p>
@endif</div>
</div>
@empty<div class="col-12">
<p class="text-muted">Фотографии работ не добавлены.</p>
</div>
@endforelse</div>
</section>
<section class="section-block">
<h2 class="section-title">Отзывы заказчиков</h2>
<div class="row g-3">
@forelse($reviews as $review)<div class="col-md-6">
<div class="simple-card">
<div class="rating-line">@for($star = 1; $star <= 5; $star++)<x-icon name="{{ $star <= $review->rating ? 'star-filled' : 'star-empty' }}" />@endfor</div>
<p class="mt-2">{{ $review->comment }}</p>
<div class="small text-muted">{{ $review->customer->surname }} · {{ optional($review->published_at)->format('d.m.Y') }}</div>
</div>
</div>
@empty<div class="col-12">
<p class="text-muted">Отзывов пока нет.</p>
</div>
@endforelse</div>
<div class="mt-3">{{ $reviews->links() }}</div>
</section>
</div>
@endsection
