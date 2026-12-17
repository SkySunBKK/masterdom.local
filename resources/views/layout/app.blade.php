<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{asset('bootstrap-5.3.8-dist/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('bootstrap-5.3.8-dist/css/custom.css')}}">
    <script src="{{asset('bootstrap-5.3.8-dist/js/bootstrap.bundle.js')}}"></script>
    <title>@yield('')</title>
</head>
@include('layout.navbar')
<body>
<div class="container">
    @yield('content')
</div>
</body>
</html>
