
<!-- End header -->
{{--<!DOCTYPE html>--}}
{{--<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">--}}
{{--    <head>--}}
{{--        <meta charset="utf-8">--}}
{{--        <meta name="viewport" content="width=device-width, initial-scale=1">--}}
{{--        <meta name="csrf-token" content="{{ csrf_token() }}">--}}

{{--        <title>{{ config('app.name', 'Laravel') }}</title>--}}

{{--        <!-- Fonts -->--}}
{{--        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">--}}

{{--        <!-- Styles -->--}}
{{--        <link rel="stylesheet" href="{{ mix('css/app.css') }}">--}}

{{--        <!-- Scripts -->--}}
{{--        <script src="{{ mix('js/app.js') }}" defer></script>--}}
{{--    </head>--}}
{{--    <body>--}}
{{--        <div class="font-sans text-gray-900 antialiased">--}}
{{--            {{ $slot }}--}}
{{--        </div>--}}
{{--    </body>--}}
{{--</html>--}}

<!DOCTYPE html>
<html lang="en"><!-- Basic -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Site Metas -->
    <title>Live Dinner Restaurant - Responsive HTML5 Template</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">

    <link rel="stylesheet" href="{{ mix('css/app.css') }}">

    <!-- Site Icons -->
    <link rel="shortcut icon" href="/live-dinner/images/favicon.ico" type="image/x-icon">
    <link rel="apple-touch-icon" href="/live-dinner/images/apple-touch-icon.png">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="/live-dinner/css/bootstrap.min.css">
    <!-- Site CSS -->
    <link rel="stylesheet" href="/live-dinner/css/style.css">
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="/live-dinner/css/responsive.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/live-dinner/css/custom.css">


    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
    <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body>
<!-- Start header -->
<header class="top-navbar">
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="index" style="flex: 2">
                <img src="/live-dinner/images/logo.png" alt="" />
            </a>

            <div style="flex: 5" class="nav-item nav-link">
                <h1>SnackCampus authentication</h1>
            </div>
        </div>
    </nav>
</header>
<!-- End header -->
<div class="font-sans text-gray-900 antialiased">
    {{ $slot }}
</div>
<script src="{{ mix('js/app.js') }}" defer></script>
</body>
</html>
