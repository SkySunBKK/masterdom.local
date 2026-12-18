@extends('layout.app')
@section('title')
    Редактировать заявку
@endsection
@section('content')
    <h1 class="marg">Редактировать заявку</h1>
    <form method="post" action="{{ route('applications.update', $application) }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="title" class="form-label">Название заявки</label>
            <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $application->title) }}">
            <div class="invalid-feedback">
                @error('title') {{ $message }} @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="category_id" class="form-label">Категория услуги</label>
            <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                <option value="">Выберите категорию</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $application->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <div class="invalid-feedback">
                @error('category_id') {{ $message }} @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="subcategory_id" class="form-label">Подкатегория</label>
            <select class="form-select @error('subcategory_id') is-invalid @enderror" id="subcategory_id" name="subcategory_id">
                <option value="">Выберите подкатегорию</option>
                @foreach($categories as $category)
                    <optgroup label="{{ $category->name }}">
                        @foreach($category->subcategories as $subcategory)
                            <option value="{{ $subcategory->id }}" @selected(old('subcategory_id', $application->subcategory_id) == $subcategory->id)>{{ $subcategory->name }}</option>
                        @endforeach
                    </optgroup>
                @endforeach
            </select>
            <div class="invalid-feedback">
                @error('subcategory_id') {{ $message }} @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Описание работ</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $application->description) }}</textarea>
            <div class="invalid-feedback">
                @error('description') {{ $message }} @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="city" class="form-label">Город</label>
            <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city', $application->city) }}">
            <div class="invalid-feedback">
                @error('city') {{ $message }} @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="address" class="form-label">Адрес выполнения работ</label>
            <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $application->address) }}">
            <div class="invalid-feedback">
                @error('address') {{ $message }} @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="desired_start_date" class="form-label">Желаемая дата начала</label>
            <input type="date" class="form-control @error('desired_start_date') is-invalid @enderror" id="desired_start_date" name="desired_start_date" value="{{ old('desired_start_date', $application->desired_start_date) }}">
            <div class="invalid-feedback">
                @error('desired_start_date') {{ $message }} @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="planned_end_date" class="form-label">Предполагаемая дата завершения</label>
            <input type="date" class="form-control @error('planned_end_date') is-invalid @enderror" id="planned_end_date" name="planned_end_date" value="{{ old('planned_end_date', $application->planned_end_date) }}">
            <div class="invalid-feedback">
                @error('planned_end_date') {{ $message }} @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="budget_min" class="form-label">Минимальный бюджет</label>
            <input type="number" class="form-control @error('budget_min') is-invalid @enderror" id="budget_min" name="budget_min" value="{{ old('budget_min', $application->budget_min) }}" step="0.01">
            <div class="invalid-feedback">
                @error('budget_min') {{ $message }} @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="budget_max" class="form-label">Максимальный бюджет</label>
            <input type="number" class="form-control @error('budget_max') is-invalid @enderror" id="budget_max" name="budget_max" value="{{ old('budget_max', $application->budget_max) }}" step="0.01">
            <div class="invalid-feedback">
                @error('budget_max') {{ $message }} @enderror
            </div>
        </div>
        @if($application->photo_urls)
            <div class="mb-3">
                <label class="form-label">Текущие фотографии</label>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($application->photo_urls as $photo)
                        <div class="text-center">
                            <img src="{{ asset($photo) }}" alt="Фото" style="max-width: 150px; max-height: 150px;">
                            <div class="form-check mt-1">
                                <input type="checkbox" class="form-check-input" id="del_{{ $loop->index }}" name="delete_photos[]" value="{{ $photo }}">
                                <label class="form-check-label small" for="del_{{ $loop->index }}">Удалить</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
        <div class="mb-3">
            <label for="photos" class="form-label">Добавить фотографии</label>
            <input type="file" class="form-control @error('photos') is-invalid @enderror" id="photos" name="photos[]" multiple accept="image/*">
            <div class="invalid-feedback">
                @error('photos') {{ $message }} @enderror
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Сохранить изменения</button>
    </form>
@endsection
