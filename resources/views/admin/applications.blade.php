@extends('layout.app')
@section('title', 'Заявки — Администратор')
@section('content')
<div class="page-heading">
    <span class="eyebrow">Администрирование</span>
    <h1>Все заявки</h1>
</div>

<form method="get" class="filter-panel mb-4">
    <div class="row g-2">
        <div class="col-md-2">
            <select class="form-select" name="category_id">
                <option value="">Категория</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <input class="form-control" name="city" value="{{ request('city') }}" placeholder="Город">
        </div>
        <div class="col-md-2">
            <select class="form-select" name="status">
                <option value="">Все статусы</option>
                @foreach(['Открыта', 'Выбор исполнителя', 'В работе', 'На проверке', 'Завершена', 'Отменена'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" class="form-control" name="date" value="{{ request('date') }}">
        </div>
        <div class="col-md-2">
            <input class="form-control" name="customer" value="{{ request('customer') }}" placeholder="Заказчик">
        </div>
        <div class="col-md-2">
            <button class="btn btn-primary w-100">Фильтр</button>
        </div>
    </div>
</form>

<div class="row g-3">
    @forelse($applications as $application)
        <div class="col-12">
            <div class="application-card">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <strong>#{{ $application->id }} · {{ $application->title }}</strong>
                    <x-status-badge :status="$application->status->name" />
                </div>
                <div class="small text-muted mt-2">
                    {{ $application->customer->surname }} {{ $application->customer->name }} ({{ $application->customer->login }})
                    · {{ $application->city }} · {{ $application->created_at->format('d.m.Y H:i') }}
                </div>
                <p class="small mt-2">{{ Str::limit($application->description, 200) }}</p>
                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="small">{{ $application->category->name }} / {{ $application->subcategory->name }} · {{ $application->proposals_count }} предложений</span>
                        <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.applications.show', $application) }}">Подробнее и история</a>
                    </div>
                    <form method="post" action="{{ route('admin.applications.toggle', $application) }}" class="d-flex gap-2">
                        @csrf
                        @if(!$application->is_blocked)
                            <input class="form-control form-control-sm" name="block_reason" placeholder="Причина блокировки" required>
                            <x-confirm-action id="confirm-application-{{ $application->id }}" label="Подтверждаю блокировку заявки" />
                            <button class="btn btn-sm btn-outline-danger">Заблокировать</button>
                        @else
                            <x-confirm-action id="confirm-application-{{ $application->id }}" label="Подтверждаю разблокировку заявки" />
                            <button class="btn btn-sm btn-outline-success">Разблокировать</button>
                        @endif
                    </form>
                </div>
                @if($application->is_blocked)
                    <p class="small text-danger mt-2 mb-0">Заблокирована: {{ $application->block_reason }}</p>
                @endif
            </div>
        </div>
    @empty
        <div class="col-12">
<div class="empty-state">Заявки не найдены.</div>
</div>
    @endforelse
</div>
<div class="mt-4">{{ $applications->links() }}</div>
@endsection
