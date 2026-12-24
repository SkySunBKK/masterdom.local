@extends('layout.app')
@section('title', 'Редактировать заявку — МастерДом')
@section('content')
<div class="page-heading">
    <a href="{{ route('applications.show', $application) }}" class="text-link">
<x-icon name="arrow-left" class="icon-before" /> К заявке</a>
    <h1 class="mt-3">Редактировать заявку</h1>
</div>

<form method="get" action="{{ route('applications.edit', $application) }}" class="filter-panel mb-4 category-picker-form">
    <div class="row g-2 align-items-end">
        <div class="col-md-8">
            <label class="form-label" for="category_id">Категория услуги</label>
            <select class="form-select" id="category_id" name="category_id" required>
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

<form method="post" action="{{ route('applications.update', $application) }}" enctype="multipart/form-data" class="form-card">
    @csrf
    <input type="hidden" name="category_id" value="{{ $selectedCategoryId }}">
    <div class="mb-3">
        <label class="form-label" for="title">Название</label>
        <input class="form-control" id="title" name="title" value="{{ old('title', $application->title) }}" required>
    </div>
    <div class="row g-3">
        <div class="col-12">
            <label class="form-label" for="subcategory_id">Подкатегория</label>
            <select class="form-select" id="subcategory_id" name="subcategory_id" required>
                <option value="">Выберите подкатегорию</option>
                @foreach($subcategories as $subcategory)
                    <option value="{{ $subcategory->id }}" @selected(old('subcategory_id', $application->subcategory_id) == $subcategory->id)>{{ $subcategory->name }}</option>
                @endforeach
            </select>
            @if($subcategories->isEmpty())
                <div class="form-text">В этой категории пока нет активных подкатегорий.</div>
            @endif
        </div>
        <div class="col-12">
            <label class="form-label" for="description">Описание</label>
            <textarea class="form-control" id="description" name="description" rows="5" required>{{ old('description', $application->description) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="city">Город</label>
            <input class="form-control" id="city" name="city" value="{{ old('city', $application->city) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="address">Адрес</label>
            <input class="form-control" id="address" name="address" value="{{ old('address', $application->address) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="desired_start_date">Дата начала</label>
            <input class="form-control" id="desired_start_date" type="date" name="desired_start_date" value="{{ old('desired_start_date', optional($application->desired_start_date)->format('Y-m-d')) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="planned_end_date">Дата завершения</label>
            <input class="form-control" id="planned_end_date" type="date" name="planned_end_date" value="{{ old('planned_end_date', optional($application->planned_end_date)->format('Y-m-d')) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="budget_min">Бюджет от, ₽</label>
            <input class="form-control" id="budget_min" type="number" name="budget_min" min="0" step="0.01" value="{{ old('budget_min', $application->budget_min) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="budget_max">Бюджет до, ₽</label>
            <input class="form-control" id="budget_max" type="number" name="budget_max" min="0" step="0.01" value="{{ old('budget_max', $application->budget_max) }}" required>
        </div>
        @if($application->photo_urls)
            <div class="col-12">
                <label class="form-label">Текущие фотографии</label>
                <div class="d-flex flex-wrap gap-3">
                    @foreach($application->photo_urls as $photo)
                        <label class="text-center">
                            <img class="application-photo" src="{{ asset($photo) }}" alt="Фото">
                            <span class="d-block small">
<input type="checkbox" name="delete_photos[]" value="{{ $photo }}"> Удалить</span>
                        </label>
                    @endforeach
                </div>
            </div>
        @endif
        <div class="col-12">
            <label class="form-label" for="photos">Добавить фотографии</label>
            <input class="form-control" id="photos" type="file" name="photos[]" accept=".jpg,.jpeg,.png,.webp" multiple>
        </div>
        <div class="col-12">
            <button class="btn btn-primary" type="submit">
<x-icon name="check" />Сохранить изменения</button>
        </div>
    </div>
</form>
@endsection
