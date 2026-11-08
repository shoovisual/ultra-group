<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Ultra Solutions — Creating Safer Workplaces')</title>
        <meta name="description" content="@yield('description', 'Personal protective equipment, corporate workwear, and training for teams that need one accountable partner.')">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-white text-ink antialiased">
        @include('layouts.header')
        @yield('content')
        @include('layouts.footer')
    </body>
</html>
