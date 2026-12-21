<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Ultra Solutions Creating Safer Workplaces')</title>
        <meta name="description" content="@yield('description', 'Personal protective equipment, corporate workwear, and training for teams that need one accountable partner.')">
        <link rel="preconnect" href="https://fonts.bunny.net">

        <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <noscript>
            <style>
                [data-product].is-skeleton .product-card-body { visibility: visible !important; }
                [data-product].is-skeleton .product-skeleton { display: none !important; }
                .lazy-preview, img[data-src] { display: none !important; }
                .lazy-full { opacity: 1 !important; filter: none !important; transform: none !important; }
                .reveal { opacity: 1 !important; transform: none !important; }
            </style>
        </noscript>
    </head>
    <body class="bg-white text-ink antialiased">
        @include('layouts.header')
        @yield('content')
        @include('layouts.footer')
        <script>
            document.documentElement.classList.add('js');
            document.querySelectorAll('main section').forEach((section) => {
                const cards = section.querySelectorAll('[data-product], article');

                if (!cards.length) {
                    section.classList.add('reveal');

                    return;
                }

                cards.forEach((card) => card.classList.add('reveal'));
                [...section.children].forEach((child) => {
                    if (!child.matches('[data-product], article') && !child.querySelector('[data-product], article')) {
                        child.classList.add('reveal');
                    }
                });
            });
        </script>
    </body>
</html>
