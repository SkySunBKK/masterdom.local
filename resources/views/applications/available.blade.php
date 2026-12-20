@extends('layout.app')
@section('title', 'Открытые заявки — МастерДом')
@section('content')
<div class="page-heading">
    <span class="eyebrow">Работа для специалистов</span>
    <h1>Открытые заявки</h1>
    <p class="text-secondary">Предложения доступны только по вашим категориям и услугам.</p>
</div>

@if(!$canPropose)
    <div class="alert alert-warning">
        Профиль исполнителя не одобрен. Просматривать заявки можно, но отправлять новые предложения вы сможете только после прохождения модерации.
    </div>
@endif

<form method="get" class="filter-panel mb-4">
    <div class="row g-2">
        <div class="col-md-2">
            <label class="form-label">Категория</label>
            <select name="category_id" class="form-select">
                <option value="">Все</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Подкатегория</label>
            <select name="subcategory_id" class="form-select">
                <option value="">Все</option>
                @foreach($subcategories as $subcategory)
                    <option value="{{ $subcategory->id }}" @selected(request('subcategory_id') == $subcategory->id)>{{ $subcategory->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Город</label>
            <input class="form-control" name="city" value="{{ request('city') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label">Дата создания</label>
            <input class="form-control" type="date" name="created_date" value="{{ request('created_date') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label">Бюджет от</label>
            <input class="form-control" type="number" name="budget_min" min="0" value="{{ request('budget_min') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label">Бюджет до</label>
            <input class="form-control" type="number" name="budget_max" min="0" value="{{ request('budget_max') }}">
        </div>
        <div class="col-12">
            <button class="btn btn-outline-primary"><x-icon name="search" />Применить фильтры</button>
        </div>
    </div>
</form>

<div class="row g-3">
    @forelse($applications as $application)
        @php($myProposal = $application->proposals->firstWhere('executor_id', Auth::id()))
        <div class="col-12">
            <div class="application-card">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <span class="badge text-bg-light">{{ $application->category->name }} / {{ $application->subcategory->name }}</span>
                    <span class="small text-muted">{{ $application->created_at->format('d.m.Y') }}</span>
                </div>
                <h2 class="h5 mt-3">{{ $application->title }}</h2>
                <p>{{ $application->description }}</p>
                <div class="application-meta">
                    <span>{{ $application->city }}</span>
                    <span>{{ $application->desired_start_date?->format('d.m.Y') }} – {{ $application->planned_end_date?->format('d.m.Y') }}</span>
                    <span>{{ number_format($application->budget_min, 0, ',', ' ') }} – {{ number_format($application->budget_max, 0, ',', ' ') }} ₽</span>
                    <span>{{ $application->proposals_count }} предложений</span>
                </div>

                @if($myProposal)
                    <div class="alert alert-light mt-3 mb-0">
                        <strong>Ваше предложение:</strong> {{ $myProposal->status }} · {{ number_format($myProposal->total_cost, 2, ',', ' ') }} ₽
                        @if($myProposal->status === 'Ожидает рассмотрения')
                            <details class="mt-2">
                                <summary class="text-link small">Редактировать предложение</summary>
                                <form method="post" action="{{ route('proposals.update', $myProposal) }}" class="mt-2">
                                    @csrf
                                    <div class="row g-2">
                                        <div class="col-md-4"><input class="form-control" type="number" min="0.01" step="0.01" name="total_cost" value="{{ $myProposal->total_cost }}" required></div>
                                        <div class="col-md-4"><input class="form-control" name="estimated_duration" value="{{ $myProposal->estimated_duration }}" required></div>
                                        <div class="col-12"><textarea class="form-control" name="work_description" rows="2" required>{{ $myProposal->work_description }}</textarea></div>
                                        <div class="col-12"><textarea class="form-control" name="comment" rows="2">{{ $myProposal->comment }}</textarea></div>
                                        <div class="col-12"><button class="btn btn-sm btn-outline-primary"><x-icon name="check" />Сохранить</button></div>
                                    </div>
                                </form>
                            </details>
                            <form method="post" action="{{ route('proposals.withdraw', $myProposal) }}" class="mt-2" onsubmit="return confirm('Отозвать предложение?')">
                                @csrf
                                <button class="btn btn-sm btn-outline-danger"><x-icon name="close" />Отозвать предложение</button>
                            </form>
                        @elseif($canPropose && in_array($myProposal->status, ['Отклонено', 'Отозвано'], true) && $application->status->name === 'Открыта')
                            <details class="mt-2">
                                <summary class="text-link small">Отправить новое предложение</summary>
                                <form method="post" action="{{ route('proposals.store', $application) }}" class="mt-2">
                                    @csrf
                                    <div class="row g-2">
                                        <div class="col-md-4"><label class="form-label">Стоимость, ₽</label><input class="form-control" type="number" min="0.01" step="0.01" name="total_cost" required></div>
                                        <div class="col-md-4"><label class="form-label">Срок выполнения</label><input class="form-control" name="estimated_duration" required></div>
                                        <div class="col-12"><label class="form-label">Описание работ</label><textarea class="form-control" name="work_description" rows="2" required></textarea></div>
                                        <div class="col-12"><label class="form-label">Комментарий заказчику</label><textarea class="form-control" name="comment" rows="2"></textarea></div>
                                        <div class="col-12"><button class="btn btn-sm btn-primary"><x-icon name="message" />Отправить снова</button></div>
                                    </div>
                                </form>
                            </details>
                        @endif
                    </div>
                @elseif($canPropose)
                    <div class="accordion mt-3" id="proposalAccordion{{ $application->id }}">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#proposalForm{{ $application->id }}"><x-icon name="message" />Отправить предложение</button>
                            </h3>
                            <div id="proposalForm{{ $application->id }}" class="accordion-collapse collapse">
                                <div class="accordion-body">
                                    <form method="post" action="{{ route('proposals.store', $application) }}">
                                        @csrf
                                        <div class="row g-2">
                                            <div class="col-md-4"><label class="form-label">Стоимость, ₽</label><input class="form-control" type="number" min="0.01" step="0.01" name="total_cost" required></div>
                                            <div class="col-md-4"><label class="form-label">Срок выполнения</label><input class="form-control" name="estimated_duration" placeholder="Например, 10 дней" required></div>
                                            <div class="col-12"><label class="form-label">Описание работ</label><textarea class="form-control" name="work_description" rows="3" required></textarea></div>
                                            <div class="col-12"><label class="form-label">Комментарий заказчику</label><textarea class="form-control" name="comment" rows="2"></textarea></div>
                                            <div class="col-12"><button class="btn btn-primary"><x-icon name="message" />Отправить предложение</button></div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    @empty
        <div class="col-12"><div class="empty-state">Подходящих открытых заявок пока нет.</div></div>
    @endforelse
</div>
<div class="mt-4">{{ $applications->links() }}</div>
@endsection
