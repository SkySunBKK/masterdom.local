@extends('layout.app')
@section('title', 'Каталог услуг — МастерДом')
@section('content')
<div class="page-heading"><span class="eyebrow">Каталог</span><h1>Услуги</h1><p class="text-secondary">Выберите нужный вид работ и сравните предложения проверенных специалистов.</p></div>
<form method="get" action="{{ route('services.index') }}" class="filter-panel mb-4">
    <div class="row g-2">
        <div class="col-md-3"><label class="form-label">Название или ключевые слова</label><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Например, укладка плитки"></div>
        <div class="col-md-2"><label class="form-label">Категория</label><select class="form-select" name="category_id"><option value="">Все</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>@endforeach</select></div>
        <div class="col-md-2"><label class="form-label">Подкатегория</label><select class="form-select" name="subcategory_id"><option value="">Все</option>@foreach($subcategories as $subcategory)<option value="{{ $subcategory->id }}" @selected(request('subcategory_id') == $subcategory->id)>{{ $subcategory->name }}</option>@endforeach</select></div>
        <div class="col-md-2"><label class="form-label">Город исполнителя</label><input class="form-control" name="city" value="{{ request('city') }}"></div>
        <div class="col-md-1"><label class="form-label">От, ₽</label><input class="form-control" type="number" min="0" name="price_min" value="{{ request('price_min') }}"></div>
        <div class="col-md-1"><label class="form-label">До, ₽</label><input class="form-control" type="number" min="0" name="price_max" value="{{ request('price_max') }}"></div>
        <div class="col-md-1 d-flex align-items-end"><button class="btn btn-primary w-100"><x-icon name="search" />Найти</button></div>
    </div>
</form>
<div class="row g-3">
    @forelse($serviceTypes as $serviceType)
        <div class="col-md-6 col-lg-4"><a href="{{ route('services.show', $serviceType) }}" class="service-card service-card-link h-100 text-decoration-none d-block">
            @if($serviceType->services->first()?->image_url)<img src="{{ asset($serviceType->services->first()->image_url) }}" alt="{{ $serviceType->name }}" class="service-image">@else<div class="service-image service-placeholder"><x-icon name="service" class="icon-slot--large" /></div>@endif
            <div class="p-3"><div class="small text-muted">{{ $serviceType->subcategory->category->name }} · {{ $serviceType->subcategory->name }}</div><h2 class="h5 mt-2">{{ $serviceType->name }}</h2><p class="small text-secondary">{{ Str::limit($serviceType->description, 130) }}</p><div class="d-flex justify-content-between align-items-center gap-2"><strong>@if($serviceType->min_price !== null)от {{ number_format($serviceType->min_price, 0, ',', ' ') }} ₽@elseСтоимость по договорённости@endif</strong><span class="small text-muted">{{ $serviceType->executor_count }} {{ $serviceType->executor_count == 1 ? 'исполнитель' : (in_array($serviceType->executor_count % 10, [2,3,4]) && !in_array($serviceType->executor_count % 100, [12,13,14]) ? 'исполнителя' : 'исполнителей') }}</span></div><div class="text-link mt-3">Посмотреть предложения <x-icon name="arrow-right" class="icon-after" /></div></div>
        </a></div>
    @empty
        <div class="col-12"><div class="empty-state">По выбранным параметрам услуги не найдены.</div></div>
    @endforelse
</div>
<div class="mt-4">{{ $serviceTypes->links() }}</div>
@endsection
