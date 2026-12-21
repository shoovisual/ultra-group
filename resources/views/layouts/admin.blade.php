<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Admin') Ultra Solutions</title>
        <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}">
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-[#f3f2ee] text-ink antialiased">
        @php
            $newQuotes = \App\Models\QuoteRequest::where('status', 'new')->count();
            $nav = [
                ['admin.dashboard', 'Dashboard', 'layout-dashboard', 'admin.dashboard'],
                ['admin.quotes.index', 'Quote requests', 'file-text', 'admin.quotes.*'],
                ['admin.products.index', 'Products', 'package', 'admin.products.*'],
                ['admin.solutions.index', 'Our solutions', 'layers', 'admin.solutions.*'],
                ['admin.articles.index', 'News and articles', 'newspaper', 'admin.articles.*'],
                ['admin.settings.edit', 'Contact details', 'map-pin', 'admin.settings.*'],
            ];
        @endphp

        <div class="lg:grid lg:min-h-screen lg:grid-cols-[16rem_1fr]">
            <aside class="flex flex-col bg-[#141414] text-white lg:sticky lg:top-0 lg:z-30 lg:h-screen lg:self-start lg:overflow-y-auto">
                <div class="flex items-center justify-between gap-4 px-6 py-5">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                        <img src="{{ asset('images/main-logo-white.svg') }}" alt="Ultra Solutions" class="w-28">
                    </a>
                    <span class="text-[10px] font-semibold tracking-[0.16em] text-primary uppercase">Admin</span>
                </div>
                <nav class="flex flex-wrap gap-1 px-3 pb-4 lg:flex-col lg:pb-0" aria-label="Admin">
                    @foreach ($nav as [$route, $label, $icon, $pattern])
                        <a href="{{ route($route) }}" @class([
                            'flex items-center gap-3 px-3 py-2.5 text-sm transition',
                            'bg-white/10 font-semibold text-white' => request()->routeIs($pattern),
                            'text-white/70 hover:bg-white/5 hover:text-white' => ! request()->routeIs($pattern),
                        ])>
                            <i data-lucide="{{ $icon }}" class="h-4 w-4 shrink-0"></i>
                            <span>{{ $label }}</span>
                            @if ($route === 'admin.quotes.index' && $newQuotes)
                                <span class="ml-auto bg-primary px-1.5 py-0.5 text-[11px] font-bold text-ink">{{ $newQuotes }}</span>
                            @endif
                        </a>
                    @endforeach
                </nav>
                <div class="mt-auto hidden border-t border-white/10 px-6 py-5 text-sm lg:block">
                    <p class="font-semibold">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-white/55">{{ auth()->user()->email }}</p>
                    <div class="mt-4 flex items-center gap-4 text-xs">
                        <a href="{{ route('home') }}" class="text-white/70 hover:text-white">View site</a>
                        <form method="post" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit" class="text-white/70 hover:text-white">Sign out</button>
                        </form>
                    </div>
                </div>
            </aside>

            <div class="min-w-0">
                <header class="sticky top-0 z-20 flex items-center justify-between gap-4 border-b border-line bg-white px-6 py-4 lg:px-10">
                    <div>
                        <h1 class="text-xl font-bold tracking-[-0.02em]">@yield('title', 'Dashboard')</h1>
                        @hasSection('subtitle')
                            <p class="mt-0.5 text-sm text-[#6b6b6b]">@yield('subtitle')</p>
                        @endif
                    </div>
                    <div class="flex items-center gap-3">
                        @yield('actions')
                        <form method="post" action="{{ route('admin.logout') }}" class="lg:hidden">
                            @csrf
                            <button type="submit" class="text-sm text-[#6b6b6b] hover:text-ink">Sign out</button>
                        </form>
                    </div>
                </header>

                <main class="px-6 py-8 lg:px-10">
                    @if (session('status'))
                        <p class="mb-6 flex items-center gap-2 border-l-2 border-[#1f9d55] bg-white px-4 py-3 text-sm">
                            <i data-lucide="check-circle-2" class="h-4 w-4 text-[#1f9d55]"></i>
                            {{ session('status') }}
                        </p>
                    @endif
                    @if ($errors->any())
                        <ul class="mb-6 space-y-1 border-l-2 border-[#e23d2b] bg-white px-4 py-3 text-sm text-[#b42318]">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif

                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
