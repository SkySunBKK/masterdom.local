@extends('layout.app')
@section('title')
    Профиль
@endsection
@section('content')
    <h1 class="marg">Профиль</h1>
    @if($profile->moderation_status === 'pending')
        <div class="alert alert-warning">Профиль на модерации</div>
    @elseif($profile->moderation_status === 'approved')
        <div class="alert alert-success">Профиль одобрен</div>
    @elseif($profile->moderation_status === 'rejected')
        <div class="alert alert-danger">Профиль отклонён: {{ $profile->moderation_comment ?? '' }}</div>
    @endif
    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="surname" class="form-label">Фамилия</label>
            <input type="text" class="form-control @error('surname') is-invalid @enderror" id="surname" name="surname" value="{{ old('surname', $user->surname) }}">
            <div class="invalid-feedback">
                @error('surname') {{ $message }} @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="name" class="form-label">Имя</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}">
            <div class="invalid-feedback">
                @error('name') {{ $message }} @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="patronymic" class="form-label">Отчество</label>
            <input type="text" class="form-control @error('patronymic') is-invalid @enderror" id="patronymic" name="patronymic" value="{{ old('patronymic', $user->patronymic) }}">
            <div class="invalid-feedback">
                @error('patronymic') {{ $message }} @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="city" class="form-label">Город</label>
            <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city', $user->city) }}">
            <div class="invalid-feedback">
                @error('city') {{ $message }} @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="phone" class="form-label">Телефон</label>
            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
            <div class="invalid-feedback">
                @error('phone') {{ $message }} @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Почта</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}">
            <div class="invalid-feedback">
                @error('email') {{ $message }} @enderror
            </div>
        </div>
        @if($user->category_id !== null)
        <div class="mb-3">
            <label for="organization_name" class="form-label">Название организации</label>
            <input type="text" class="form-control @error('organization_name') is-invalid @enderror" id="organization_name" name="organization_name" value="{{ old('organization_name', $user->organization_name) }}">
            <div class="invalid-feedback">
                @error('organization_name') {{ $message }} @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="category_id" class="form-label">Основная категория услуг</label>
            <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id">
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected($user->category_id == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            <div class="invalid-feedback">
                @error('category_id') {{ $message }} @enderror
            </div>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Описание деятельности</label>
            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="4">{{ old('description', $profile->description) }}</textarea>
            <div class="invalid-feedback">
                @error('description') {{ $message }} @enderror
            </div>
        </div>
        @endif
        <div class="mb-3">
            <label for="avatar" class="form-label">Фото профиля</label>
            @if($profile->avatar_url)
                <div class="mb-2">
                    <img src="{{ asset($profile->avatar_url) }}" alt="avatar" width="100">
                </div>
            @endif
            <input type="file" class="form-control @error('avatar') is-invalid @enderror" id="avatar" name="avatar" accept="image/*">
            <div class="invalid-feedback">
                @error('avatar') {{ $message }} @enderror
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Сохранить</button>
        @if($profile->moderation_status === 'draft' || $profile->moderation_status === 'rejected')
            <button type="submit" name="action" value="submit" class="btn btn-primary">Отправить на модерацию</button>
        @endif
    </form>
    @if($user->category_id !== null)
        <div style="max-width: 560px; margin: 0 auto 3rem;">
            <div class="card p-4">
                <h2 class="h5 mb-3">Портфолио</h2>

                @if($portfolio->count() > 0)
                    <div class="row g-3 mb-3">
                        @foreach($portfolio as $item)
                            <div class="col-6">
                                <div class="card">
                                    <img src="{{ asset($item->image_url) }}" alt="portfolio" style="height: 150px; width: 100%; object-fit: cover;">
                                    <div class="card-body p-2">
                                        @if($item->description)
                                            <p class="small mb-2">{{ $item->description }}</p>
                                        @endif
                                        <form method="post" action="{{ route('profile.portfolio.delete', $item) }}">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger w-100">Удалить</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted small">Фотографий пока нет.</p>
                @endif
                <form method="post" action="{{ route('profile.portfolio.add') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-2">
                        <label for="portfolio_image" class="form-label">Фото работы</label>
                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="portfolio_image" name="image" accept="image/*">
                        <div class="invalid-feedback">
                            @error('image') {{ $message }} @enderror
                        </div>
                    </div>
                    <div class="mb-2">
                        <label for="portfolio_description" class="form-label">Описание</label>
                        <input type="text" class="form-control @error('description') is-invalid @enderror" id="portfolio_description" name="description" value="{{ old('description') }}">
                        <div class="invalid-feedback">
                            @error('description') {{ $message }} @enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Добавить фото</button>
                </form>
            </div>
        </div>
    @endif
@endsection
