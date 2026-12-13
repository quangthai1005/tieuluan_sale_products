<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title inertia>{{ config('app.name', 'ThaiHQDevShop') }}</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ url('/favicon.svg') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ url('/favicon-32.png') }}">
    <link rel="apple-touch-icon" href="{{ url('/apple-touch-icon.png') }}">

    <!-- Icons -->
    <link rel="stylesheet" href="{{ url('/vendors/fontawesome/css/all.min.css') }}">

    <!-- Scripts -->
    @routes
    @vite('resources/js/app.js')
    @inertiaHead
</head>

<body class="font-sans antialiased">
    @inertia
</body>

</html>
