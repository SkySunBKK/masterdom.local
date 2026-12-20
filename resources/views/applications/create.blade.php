@extends('layout.app')
@section('title', 'Создать заявку — МастерДом')
@section('content')
<div class="page-heading"><a href="{{ route('applications.index') }}" class="text-link"><x-icon name="arrow-left" class="icon-before" /> Мои заявки</a><h1 class="mt-3">Новая заявка</h1><p class="text-secondary">Опишите задачу подробно, чтобы исполнители могли подготовить точные предложения.</p></div>
<form method="post" action="{{ route('applications.store') }}" enctype="multipart/form-data" class="form-card">@csrf
    <div class="mb-3"><label class="form-label">Название заявки</label><input class="form-control" name="title" value="{{ old('title') }}" maxlength="200" required></div>
    <div class="row g-3"><div class="col-md-6"><label class="form-label">Категория</label><select class="form-select" id="category_id" name="category_id" required><option value="">Выберите категорию</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>@endforeach</select></div><div class="col-md-6"><label class="form-label">Подкатегория</label><select class="form-select" name="subcategory_id" id="subcategory_id" required><option value="">Выберите подкатегорию</option>@foreach($categories as $category)@foreach($category->subcategories as $subcategory)<option data-category="{{ $category->id }}" value="{{ $subcategory->id }}" @selected(old('subcategory_id') == $subcategory->id)>{{ $subcategory->name }}</option>@endforeach @endforeach</select></div>
    <div class="col-12"><label class="form-label">Подробное описание</label><textarea class="form-control" name="description" rows="5" required>{{ old('description') }}</textarea></div><div class="col-md-6"><label class="form-label">Город</label><input class="form-control" name="city" value="{{ old('city') }}" required></div><div class="col-md-6"><label class="form-label">Адрес выполнения работ</label><input class="form-control" name="address" value="{{ old('address') }}" required></div><div class="col-md-6"><label class="form-label">Желаемая дата начала</label><input class="form-control" type="date" name="desired_start_date" value="{{ old('desired_start_date') }}" min="{{ now()->toDateString() }}" required></div><div class="col-md-6"><label class="form-label">Предполагаемая дата завершения</label><input class="form-control" type="date" name="planned_end_date" value="{{ old('planned_end_date') }}" required></div><div class="col-md-6"><label class="form-label">Минимальный бюджет, ₽</label><input class="form-control" type="number" name="budget_min" min="0" step="0.01" value="{{ old('budget_min') }}" required></div><div class="col-md-6"><label class="form-label">Максимальный бюджет, ₽</label><input class="form-control" type="number" name="budget_max" min="0" step="0.01" value="{{ old('budget_max') }}" required></div><div class="col-12"><label class="form-label">Фотографии объекта (до 10 файлов, JPG/PNG/WEBP, до 5 МБ каждый)</label><input class="form-control" type="file" name="photos[]" accept=".jpg,.jpeg,.png,.webp" multiple></div><div class="col-12 d-flex gap-2"><button class="btn btn-primary">Опубликовать заявку</button><a class="btn btn-light" href="{{ route('applications.index') }}">Отмена</a></div></div>
</form>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const category = document.getElementById('category_id');
    const subcategory = document.getElementById('subcategory_id');
    function filterSubcategories() {
        Array.from(subcategory.options).forEach(function (option) {
            if (!option.value) return;
            option.hidden = option.dataset.category !== category.value;
            if (option.hidden && option.selected) subcategory.value = '';
        });
    }
    category.addEventListener('change', filterSubcategories);
    filterSubcategories();
});
</script>
@endpush
