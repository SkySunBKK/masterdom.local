@extends('layout.app')
@section('title', 'Редактировать заявку — МастерДом')
@section('content')
<div class="page-heading"><a href="{{ route('applications.show', $application) }}" class="text-link"><x-icon name="arrow-left" class="icon-before" /> К заявке</a><h1 class="mt-3">Редактировать заявку</h1></div>
<form method="post" action="{{ route('applications.update', $application) }}" enctype="multipart/form-data" class="form-card">@csrf
    <div class="mb-3"><label class="form-label">Название</label><input class="form-control" name="title" value="{{ old('title', $application->title) }}" required></div>
    <div class="row g-3"><div class="col-md-6"><label class="form-label">Категория</label><select class="form-select" name="category_id" id="category_id" required>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id', $application->category_id) == $category->id)>{{ $category->name }}</option>@endforeach</select></div><div class="col-md-6"><label class="form-label">Подкатегория</label><select class="form-select" name="subcategory_id" id="subcategory_id" required>@foreach($categories as $category)@foreach($category->subcategories as $subcategory)<option data-category="{{ $category->id }}" value="{{ $subcategory->id }}" @selected(old('subcategory_id', $application->subcategory_id) == $subcategory->id)>{{ $subcategory->name }}</option>@endforeach @endforeach</select></div>
    <div class="col-12"><label class="form-label">Описание</label><textarea class="form-control" name="description" rows="5" required>{{ old('description', $application->description) }}</textarea></div><div class="col-md-6"><label class="form-label">Город</label><input class="form-control" name="city" value="{{ old('city', $application->city) }}" required></div><div class="col-md-6"><label class="form-label">Адрес</label><input class="form-control" name="address" value="{{ old('address', $application->address) }}" required></div><div class="col-md-6"><label class="form-label">Дата начала</label><input class="form-control" type="date" name="desired_start_date" value="{{ old('desired_start_date', optional($application->desired_start_date)->format('Y-m-d')) }}" required></div><div class="col-md-6"><label class="form-label">Дата завершения</label><input class="form-control" type="date" name="planned_end_date" value="{{ old('planned_end_date', optional($application->planned_end_date)->format('Y-m-d')) }}" required></div><div class="col-md-6"><label class="form-label">Бюджет от, ₽</label><input class="form-control" type="number" name="budget_min" min="0" step="0.01" value="{{ old('budget_min', $application->budget_min) }}" required></div><div class="col-md-6"><label class="form-label">Бюджет до, ₽</label><input class="form-control" type="number" name="budget_max" min="0" step="0.01" value="{{ old('budget_max', $application->budget_max) }}" required></div>
    @if($application->photo_urls)<div class="col-12"><label class="form-label">Текущие фотографии</label><div class="d-flex flex-wrap gap-3">@foreach($application->photo_urls as $photo)<label class="text-center"><img class="application-photo" src="{{ asset($photo) }}" alt="Фото"><span class="d-block small"><input type="checkbox" name="delete_photos[]" value="{{ $photo }}"> Удалить</span></label>@endforeach</div></div>@endif
    <div class="col-12"><label class="form-label">Добавить фотографии</label><input class="form-control" type="file" name="photos[]" accept=".jpg,.jpeg,.png,.webp" multiple></div><div class="col-12"><button class="btn btn-primary"><x-icon name="check" />Сохранить изменения</button></div></div>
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
