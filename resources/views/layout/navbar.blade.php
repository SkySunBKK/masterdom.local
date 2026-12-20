<header class="site-header">
    <nav class="navbar navbar-expand-lg navbar-custom" aria-label="Основная навигация">
        <div class="navbar-inner">
            <a class="navbar-brand" href="{{ route('index') }}" aria-label="МастерДом — главная">
                <img class="brand-mark brand-mark-light" src="{{ asset('images/icons/brand-mark.svg') }}" alt="">
                <img class="brand-mark brand-mark-dark" src="{{ asset('images/icons/brand-mark-dark.svg') }}" alt="">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Открыть меню">
                <x-icon name="menu" />
            </button>

            <div class="collapse navbar-collapse" id="navbarScroll">
                <ul class="navbar-nav">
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
                            <a class="nav-link nav-link-notifications {{ request()->routeIs('notifications.*') ? 'active' : '' }}" href="{{ route('notifications.index') }}">
                                Уведомления
                                @php($unread = Auth::user()->notifications()->where('is_read', false)->count())
                                @if($unread > 0)<span class="badge text-bg-danger">{{ $unread }}</span>@endif
                            </a>
                        </li>
                    @endauth
                </ul>

                <div class="nav-actions">
                    <button type="button" class="theme-toggle" id="themeToggle" aria-label="Переключить тему" title="Переключить тему" aria-pressed="false">
                        <x-icon name="theme" />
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
</header>
