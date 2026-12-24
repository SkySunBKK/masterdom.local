@extends('layout.app')
@section('title', 'Категории услуг — Администратор')
@section('content')
<div class="page-heading">
    <span class="eyebrow">Администрирование</span>
    <h1>Категории и справочник услуг</h1>
    <p class="text-secondary">Неиспользуемые разделы деактивируются, чтобы сохранить историю заказов.</p>
</div>

<div class="simple-card admin-category-create mb-4">
    <div class="admin-card-heading">
        <div>
            <h2 class="h5 mb-1">Добавить категорию</h2>
            <p class="small text-muted mb-0">Создайте новый раздел каталога услуг.</p>
        </div>
    </div>
    <form method="post" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data" class="admin-category-create-form">
        @csrf
        <div class="admin-form-field">
            <label class="form-label" for="new-category-name">Название</label>
            <input id="new-category-name" class="form-control" name="name" placeholder="Например, Ремонт квартир" required>
        </div>
        <div class="admin-form-field">
            <label class="form-label" for="new-category-description">Описание</label>
            <input id="new-category-description" class="form-control" name="description" placeholder="Краткое описание категории">
        </div>
        <div class="admin-form-field">
            <label class="form-label" for="new-category-image">Изображение</label>
            <input id="new-category-image" class="form-control" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
        </div>
        <div class="admin-form-submit">
            <button type="submit" class="btn btn-primary">
<x-icon name="plus" />Добавить</button>
        </div>
    </form>
</div>

<div class="admin-category-list">
    @forelse($categories as $category)
        <section class="simple-card admin-category-card mb-4">
            <div class="admin-category-heading">
                <div class="admin-category-title">
                    <h2 class="h5 mb-1">{{ $category->name }}</h2>
                    @if(!$category->is_active)
                        <x-status-badge status="Неактивна" />
                    @endif
                </div>
                @if($category->description)
                    <p class="small text-muted mb-0">{{ $category->description }}</p>
                @endif
            </div>

            <form method="post" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data" class="admin-category-edit-form">
                @csrf
                <div class="admin-form-field">
                    <label class="form-label" for="category-name-{{ $category->id }}">Название</label>
                    <input id="category-name-{{ $category->id }}" class="form-control form-control-sm" name="name" value="{{ $category->name }}" required>
                </div>
                <div class="admin-form-field">
                    <label class="form-label" for="category-description-{{ $category->id }}">Описание</label>
                    <input id="category-description-{{ $category->id }}" class="form-control form-control-sm" name="description" value="{{ $category->description }}">
                </div>
                <div class="admin-form-field">
                    <label class="form-label" for="category-image-{{ $category->id }}">Изображение</label>
                    <input id="category-image-{{ $category->id }}" class="form-control form-control-sm" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
                </div>
                <label class="admin-active-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked($category->is_active)>
                    <span>Активна</span>
                </label>
                <div class="admin-form-submit">
                    <button type="submit" class="btn btn-sm btn-outline-primary">
<x-icon name="check" />Сохранить</button>
                </div>
            </form>

            <div class="admin-subcategories">
                <div class="admin-subsection-heading">
                    <h3 class="h6 mb-0">Подкатегории</h3>
                    <span class="small text-muted">{{ $category->subcategories->count() }}</span>
                </div>

                @foreach($category->subcategories as $subcategory)
                    <div class="admin-subcategory-card">
                        <div class="admin-subcategory-heading">
                            <strong>{{ $subcategory->name }}</strong>
                            @if(!$subcategory->is_active)
                                <x-status-badge status="Неактивна" />
                            @endif
                        </div>

                        <div class="admin-subcategory-edit-row">
                            <form method="post" action="{{ route('admin.subcategories.update', $subcategory) }}" class="admin-inline-form">
                                @csrf
                                <div class="admin-form-field">
                                    <label class="form-label" for="subcategory-name-{{ $subcategory->id }}">Название</label>
                                    <input id="subcategory-name-{{ $subcategory->id }}" class="form-control form-control-sm" name="name" value="{{ $subcategory->name }}" required>
                                </div>
                                <div class="admin-form-field">
                                    <label class="form-label" for="subcategory-description-{{ $subcategory->id }}">Описание</label>
                                    <input id="subcategory-description-{{ $subcategory->id }}" class="form-control form-control-sm" name="description" value="{{ $subcategory->description }}" placeholder="Описание">
                                </div>
                                <label class="admin-active-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked($subcategory->is_active)>
                                    <span>Активна</span>
                                </label>
                                <div class="admin-form-submit">
                                    <button type="submit" class="btn btn-sm btn-outline-primary">
<x-icon name="check" />Сохранить</button>
                                </div>
                            </form>
                            <form method="post" action="{{ route('admin.subcategories.destroy', $subcategory) }}" class="admin-deactivate-form">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-danger">Деактивировать</button>
                            </form>
                        </div>

                        <div class="admin-service-types">
                            <h4 class="admin-service-types-title">Виды услуг</h4>
                            @foreach($subcategory->serviceTypes as $type)
                                <div class="admin-service-type-row">
                                    <div class="admin-service-type-name">
                                        <span>{{ $type->name }}</span>
                                        @if(!$type->is_active)
                                            <x-status-badge status="Неактивна" />
                                        @endif
                                    </div>
                                    <div class="admin-service-type-controls">
                                        <form method="post" action="{{ route('admin.serviceTypes.update', $type) }}" class="admin-inline-form admin-service-type-form">
                                            @csrf
                                            <div class="admin-form-field">
                                                <label class="form-label" for="service-type-name-{{ $type->id }}">Название</label>
                                                <input id="service-type-name-{{ $type->id }}" class="form-control form-control-sm" name="name" value="{{ $type->name }}" required>
                                            </div>
                                            <div class="admin-form-field">
                                                <label class="form-label" for="service-type-description-{{ $type->id }}">Описание</label>
                                                <input id="service-type-description-{{ $type->id }}" class="form-control form-control-sm" name="description" value="{{ $type->description }}" placeholder="Описание">
                                            </div>
                                            <label class="admin-active-switch">
                                                <input class="form-check-input" type="checkbox" name="is_active" value="1" @checked($type->is_active)>
                                                <span>Активна</span>
                                            </label>
                                            <div class="admin-form-submit">
                                                <button type="submit" class="btn btn-sm btn-outline-primary">
<x-icon name="check" />Сохранить</button>
                                            </div>
                                        </form>
                                        <form method="post" action="{{ route('admin.serviceTypes.destroy', $type) }}" class="admin-deactivate-form">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Деактивировать вид услуги">
<x-icon name="close" />Деактивировать</button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach

                            <form method="post" action="{{ route('admin.serviceTypes.store') }}" class="admin-add-form">
                                @csrf
                                <input type="hidden" name="subcategory_id" value="{{ $subcategory->id }}">
                                <div class="admin-form-field">
                                    <label class="form-label" for="new-service-type-{{ $subcategory->id }}">Новый вид услуги</label>
                                    <input id="new-service-type-{{ $subcategory->id }}" class="form-control form-control-sm" name="name" placeholder="Название вида услуги" required>
                                </div>
                                <div class="admin-form-field">
                                    <label class="form-label" for="new-service-description-{{ $subcategory->id }}">Описание</label>
                                    <input id="new-service-description-{{ $subcategory->id }}" class="form-control form-control-sm" name="description" placeholder="Описание">
                                </div>
                                <div class="admin-form-submit">
                                    <button type="submit" class="btn btn-sm btn-outline-success">Добавить</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach

                <form method="post" action="{{ route('admin.subcategories.store') }}" class="admin-add-form admin-add-subcategory">
                    @csrf
                    <input type="hidden" name="category_id" value="{{ $category->id }}">
                    <div class="admin-form-field">
                        <label class="form-label" for="new-subcategory-{{ $category->id }}">Новая подкатегория</label>
                        <input id="new-subcategory-{{ $category->id }}" class="form-control form-control-sm" name="name" placeholder="Название подкатегории" required>
                    </div>
                    <div class="admin-form-field">
                        <label class="form-label" for="new-subcategory-description-{{ $category->id }}">Описание</label>
                        <input id="new-subcategory-description-{{ $category->id }}" class="form-control form-control-sm" name="description" placeholder="Описание">
                    </div>
                    <div class="admin-form-submit">
                        <button type="submit" class="btn btn-sm btn-outline-success">Добавить подкатегорию</button>
                    </div>
                </form>
            </div>

            @if($category->is_active)
                <form method="post" action="{{ route('admin.categories.destroy', $category) }}" class="admin-category-deactivate">
                    @csrf
                    <x-confirm-action id="confirm-category-{{ $category->id }}" label="Подтверждаю деактивацию категории и её подкатегорий" />
                    <button type="submit" class="btn btn-sm btn-outline-danger">Деактивировать категорию</button>
                </form>
            @endif
        </section>
    @empty
        <div class="empty-state">Категории не созданы.</div>
    @endforelse
</div>

<div class="mt-4">{{ $categories->links() }}</div>
@endsection
