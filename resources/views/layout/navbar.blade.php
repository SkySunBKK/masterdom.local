<nav class="navbar navbar-expand-lg navbar-custom">
    <div class="container">
        <a class="navbar-brand" href="{{ route('index') }}">
            <span class="brand-icon"><x-icon name="brand-mark" class="icon-slot--large" /></span>
            <span class="brand-text">Мастер<span>Дом</span></span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Открыть меню">
            <x-icon name="menu" />
        </button>

        <div class="collapse navbar-collapse" id="navbarScroll">
            <ul class="navbar-nav mx-auto my-2 my-lg-0">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('index') ? 'active' : '' }}" href="{{ route('index') }}">Главная</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">Услуги</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('executors.*') ? 'active' : '' }}" href="{{ route('executors.index') }}">Исполнители</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('how') ? 'active' : '' }}" href="{{ route('how') }}">Как это работает</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contacts') ? 'active' : '' }}" href="{{ route('contacts') }}">Контакты</a></li>
                @auth
                    @if(Auth::user()->isAdmin())
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.index') }}">Администрирование</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}">Личный кабинет</a></li>
                    @endif
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="{{ route('notifications.index') }}">
                            Уведомления
                            @php($unread = Auth::user()->notifications()->where('is_read', false)->count())
                            @if($unread > 0)<span class="badge text-bg-danger">{{ $unread }}</span>@endif
                        </a>
                    </li>
                @endauth
            </ul>

            <div class="d-flex align-items-center gap-2 nav-actions">
                <button type="button" class="theme-toggle" id="themeToggle" aria-label="Переключить тему" title="Переключить тему">
                    <x-icon name="theme" />
                    <span class="theme-toggle-text" data-theme-label>Тёмная тема</span>
                </button>
                @guest
                    <a href="{{ route('auth') }}" class="btn btn-login"><x-icon name="login" />Войти</a>
                    <a href="{{ route('registration') }}" class="btn btn-create"><x-icon name="register" />Регистрация</a>
                @endguest
                @auth
                    @if(Auth::user()->isCustomer())
                        <a href="{{ route('applications.create') }}" class="btn btn-create"><x-icon name="plus" />Создать заявку</a>
                    @elseif(Auth::user()->isExecutor())
                        <a href="{{ route('executor.applications') }}" class="btn btn-create">Найти заявку</a>
                    @endif
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-login" type="submit"><x-icon name="logout" />Выйти</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</nav>
