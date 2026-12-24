<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-custom" aria-label="Основная навигация">
        <div class="navbar-inner">
            <a class="navbar-brand" href="{{ route('index') }}" aria-label="МастерДом — главная">
                <img class="brand-mark brand-mark-light" src="{{ asset('images/icons/brand-mark.png') }}" alt="МастерДом" loading="eager" decoding="async">
                <img class="brand-mark brand-mark-dark" src="{{ asset('images/icons/brand-mark-dark.png') }}" alt="МастерДом" loading="eager" decoding="async">
            </a>
            <div class="navbar-collapse navbar-collapse-static">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('index') ? 'active' : '' }}" href="{{ route('index') }}">Главная</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">Услуги</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('executors.*') ? 'active' : '' }}" href="{{ route('executors.index') }}">Исполнители</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('how') ? 'active' : '' }}" href="{{ route('how') }}">Как это работает</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contacts') ? 'active' : '' }}" href="{{ route('contacts') }}">Контакты</a>
                    </li>
                    @auth
                        @if(Auth::user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.index') }}">Администрирование</a>
                            </li>
                        @else
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('profile') ? 'active' : '' }}" href="{{ route('profile') }}">Личный кабинет</a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link nav-link-notifications {{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="{{ route('notifications.index') }}">Уведомления
                                @php
                                    $unread = Auth::user()->notifications()->where('is_read', false)->count();
                                @endphp
                                @if($unread > 0)
                                    <span class="badge text-bg-danger notification-count">
                                        {{ $unread }}
                                    </span>
                                @endif
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
            <div class="nav-actions">
                <form method="post" action="{{ route('theme.toggle') }}" class="theme-toggle-form">
                    @csrf
                    <button type="submit" class="theme-toggle" aria-label="{{ session('theme', 'light') === 'dark' ? 'Включить светлую тему' : 'Включить тёмную тему' }}" title="{{ session('theme', 'light') === 'dark' ? 'Включить светлую тему' : 'Включить тёмную тему' }}">
                        <x-icon name="theme" />
                    </button>
                </form>

                @guest
                    <a href="{{ route('auth') }}" class="btn btn-login"><x-icon name="login" />Войти
                    </a>
                    <a href="{{ route('registration') }}" class="btn btn-create"><x-icon name="register" />Регистрация
                    </a>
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
    </nav>
</header>
