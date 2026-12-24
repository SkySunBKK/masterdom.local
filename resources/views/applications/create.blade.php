@extends('layout.app')
@section('title', 'Создать заявку — МастерДом')
@section('content')
<div class="page-heading">
    <a href="{{ route('applications.index') }}" class="text-link">
<x-icon name="arrow-left" class="icon-before" /> Мои заявки</a>
    <h1 class="mt-3">Новая заявка</h1>
    <p class="text-secondary">Сначала выберите категорию, чтобы показать подходящие подкатегории.</p>
</div>

<form method="get" action="{{ route('applications.create') }}" class="filter-panel mb-4 category-picker-form">
    <div class="row g-2 align-items-end">
        <div class="col-md-8">
            <label class="form-label" for="category_id">Категория услуги</label>
            <select class="form-select" id="category_id" name="category_id" required>
                <option value="">Выберите категорию</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $selectedCategoryId === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <button class="btn btn-outline-primary w-100" type="submit">Показать подкатегории</button>
        </div>
    </div>
</form>

@if($selectedCategoryId)
    <form method="post" action="{{ route('applications.store') }}" enctype="multipart/form-data" class="form-card">
        @csrf
        <input type="hidden" name="category_id" value="{{ $selectedCategoryId }}">
        <div class="mb-3">
            <label class="form-label" for="title">Название заявки</label>
            <input class="form-control" id="title" name="title" value="{{ old('title') }}" maxlength="200" required>
        </div>
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label" for="subcategory_id">Подкатегория</label>
                <select class="form-select" id="subcategory_id" name="subcategory_id" required>
                    <option value="">Выберите подкатегорию</option>
                    @foreach($subcategories as $subcategory)
                        <option value="{{ $subcategory->id }}" @selected(old('subcategory_id') == $subcategory->id)>{{ $subcategory->name }}</option>
                    @endforeach
                </select>
                @if($subcategories->isEmpty())
                    <div class="form-text">В этой категории пока нет активных подкатегорий.</div>
                @endif
            </div>
            <div class="col-12">
                <label class="form-label" for="description">Подробное описание</label>
                <textarea class="form-control" id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="city">Город</label>
                <input class="form-control" id="city" name="city" value="{{ old('city') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="address">Адрес выполнения работ</label>
                <input class="form-control" id="address" name="address" value="{{ old('address') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="desired_start_date">Желаемая дата начала</label>
                <input class="form-control" id="desired_start_date" type="date" name="desired_start_date" value="{{ old('desired_start_date') }}" min="{{ now()->toDateString() }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="planned_end_date">Предполагаемая дата завершения</label>
                <input class="form-control" id="planned_end_date" type="date" name="planned_end_date" value="{{ old('planned_end_date') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="budget_min">Минимальный бюджет, ₽</label>
                <input class="form-control" id="budget_min" type="number" name="budget_min" min="0" step="0.01" value="{{ old('budget_min') }}" required>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="budget_max">Максимальный бюджет, ₽</label>
                <input class="form-control" id="budget_max" type="number" name="budget_max" min="0" step="0.01" value="{{ old('budget_max') }}" required>
            </div>
            <div class="col-12">
                <label class="form-label" for="photos">Фотографии объекта (до 10 файлов, JPG/PNG/WEBP, до 5 МБ каждый)</label>
                <input class="form-control" id="photos" type="file" name="photos[]" accept=".jpg,.jpeg,.png,.webp" multiple>
            </div>
            <div class="col-12 d-flex flex-wrap gap-2">
                <button class="btn btn-primary" type="submit">Опубликовать заявку</button>
                <a class="btn btn-light" href="{{ route('applications.index') }}">Отмена</a>
            </div>
        </div>
    </form>
@else
    <div class="empty-state">Выберите категорию выше и нажмите «Показать подкатегории», чтобы продолжить создание заявки.</div>
@endif
@endsection
