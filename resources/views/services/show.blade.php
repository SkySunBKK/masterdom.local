@extends('layout.app')
@section('title', $serviceType->name . ' — МастерДом')
@section('content')
<div class="page-heading">
    <a href="{{ route('services.index') }}" class="text-link">
<x-icon name="arrow-left" class="icon-before" /> Все услуги</a>
    <span class="eyebrow d-block mt-3">{{ $serviceType->subcategory->category->name }} / {{ $serviceType->subcategory->name }}</span>
    <h1>{{ $serviceType->name }}</h1>
    <p>{{ $serviceType->description }}</p>
</div>

<section class="section-block">
    <div class="section-heading">
<h2 class="section-title">Исполнители этой услуги</h2>
</div>
    <div class="row g-3">
        @forelse($services as $service)
            <div class="col-md-6 col-lg-4">
                <article class="service-card p-3 h-100 service-offer-card">
                    @if($service->image_url)
                        <img src="{{ asset($service->image_url) }}" alt="{{ $serviceType->name }}" class="service-image mb-3">
                    @else
                        <div class="service-image service-placeholder mb-3">
<x-icon name="service" class="icon-slot--large" />
</div>
                    @endif
                    <h3 class="h5">{{ $service->executor->organization_name ?: $service->executor->surname . ' ' . $service->executor->name }}</h3>
                    <p class="text-muted small">{{ $service->executor->city }}</p>
                    <p class="service-offer-description">{{ $service->description }}</p>
                    <strong class="service-offer-price">от {{ number_format($service->min_price, 0, ',', ' ') }} ₽ / {{ $service->unit }}</strong>
                    <a class="btn btn-outline-primary w-100 mt-3" href="{{ route('executors.show', $service->executor) }}">Открыть профиль</a>
                </article>
            </div>
        @empty
            <div class="col-12">
<div class="empty-state">Пока нет исполнителей, предлагающих эту услугу.</div>
</div>
        @endforelse
    </div>
</section>
<div class="mt-4">{{ $services->links() }}</div>
@endsection
