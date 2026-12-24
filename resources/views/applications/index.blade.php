@extends('layout.app')
@section('title', 'Мои заявки — МастерДом')
@section('content')
<div class="page-heading">
<span class="eyebrow">Личный кабинет</span>
<h1>Мои заявки</h1>
<p>Все ваши заявки и их текущие статусы.</p>
</div>
<div class="page-actions">
<a class="btn btn-primary" href="{{ route('applications.create') }}">Создать заявку</a>
</div>
<form class="filter-panel mb-4" method="get">
<div class="row g-2 align-items-end">
<div class="col-md-4">
<label class="form-label">Статус</label>
<select class="form-select" name="status">
<option value="">Все статусы</option>
@foreach(['Открыта','Выбор исполнителя','В работе','На проверке','Завершена','Отменена'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
@endforeach</select>
</div>
<div class="col-md-2">
<button class="btn btn-outline-primary w-100">Применить</button>
</div>
</div>
</form>
<div class="row g-3">
@forelse($applications as $application)<div class="col-12">
<div class="application-card application-list-card">
<div class="application-list-card-head">
<span class="badge text-bg-light">{{ $application->category->name }} / {{ $application->subcategory->name }}</span>
<x-status-badge :status="$application->status->name" class="application-list-status" />
</div>
<h2 class="h5 mt-3">
<a class="text-decoration-none" href="{{ route('applications.show', $application) }}">{{ $application->title }}</a>
</h2>
<p class="text-secondary small">{{ Str::limit($application->description, 160) }}</p>
<div class="application-meta">
<span>{{ $application->city }}</span>
<span>{{ $application->created_at->format('d.m.Y') }}</span>
<span>{{ number_format($application->budget_min, 0, ',', ' ') }} – {{ number_format($application->budget_max, 0, ',', ' ') }} ₽</span>
<span>{{ $application->proposals_count }} предложений</span>
</div>
<a class="btn btn-sm btn-outline-primary application-details-button mt-3" href="{{ route('applications.show', $application) }}">Подробнее <x-icon name="arrow-right" class="icon-after" />
</a>
</div>
</div>
@empty<div class="col-12">
<div class="empty-state">У вас пока нет заявок. Создайте первую, чтобы получить предложения исполнителей.</div>
</div>
@endforelse</div>
<div class="mt-4">{{ $applications->links() }}</div>
@endsection
