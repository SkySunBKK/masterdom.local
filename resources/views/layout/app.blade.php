<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'МастерДом — строительные и ремонтные услуги')</title>
    <script src="{{ asset('js/theme.js') }}"></script>
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('fonts/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('bootstrap-5.3.8-dist/css/custom.css') }}">
    @stack('styles')
</head>
<body class="@yield('body_class')">
@include('layout.navbar')
<main class="@yield('main_class', 'container page-container')">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Закрыть"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger mt-3" role="alert">
            <strong>Проверьте заполнение формы:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('content')
</main>
<footer class="site-footer">
    <div class="footer-inner">
        <span>© {{ date('Y') }} МастерДом</span>
        <span>Платформа заказа строительных и ремонтных услуг</span>
        <a href="{{ route('contacts') }}">Связаться с нами</a>
    </div>
</footer>
<script src="{{ asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
@stack('scripts')
</body>
</html>
