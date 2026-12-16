<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{asset('bootstrap-5.3.8-dist/css/bootstrap.min.css')}}">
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
