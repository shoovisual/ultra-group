@php
    use App\Models\Setting;

    $navLink = function (bool $active) {
        return $active
            ? 'relative py-2 text-sm font-bold text-ink after:absolute after:top-[2rem] after:left-1/2 after:h-[2px] after:w-full after:-translate-x-1/2 after:bg-primary'
            : 'py-2 text-sm font-medium text-[#3d3d3d] hover:text-ink';
    };
    $phone = Setting::get('phone');
    $email = Setting::get('email');
@endphp

<div class="bg-[#141414] sm:block hidden text-[11px] text-white/75">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-6 gap-y-1 px-6 py-2 lg:px-8">
        <p class="uppercase">Tanzanian-owned. People-focused.</p>
        <p class="flex items-center gap-4">
            <a href="mailto:{{ $email }}" class="hover:text-white">{{ $email }}</a>
            <a href="{{ Setting::telHref($phone) }}" class="hover:text-white">{{ $phone }}</a>
        </p>
    </div>
</div>

<header id="top" class="sticky top-0 z-40 border-b border-[#eceae4] bg-white">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-6 px-6 py-3.5 lg:px-8">
        <a href="{{ url('/') }}" class="order-1 flex items-center gap-2.5" aria-label="Ultra Solutions home">
            <img src="{{ asset('images/main-logo.svg') }}" alt="Ultra Solutions logo" class="md:w-30 w-20">
        </a>

        <nav id="site-menu" data-menu class="site-nav order-3 lg:order-2 lg:mx-auto" aria-label="Primary">
            <a href="{{ route('about') }}" class="{{ $navLink(request()->routeIs('about')) }}">About us</a>
            <a href="{{ route('solutions') }}" class="{{ $navLink(request()->routeIs('solutions')) }}">Our solutions</a>
            <a href="{{ route('products') }}" class="{{ $navLink(request()->routeIs('products', 'product')) }}">Products</a>
            <a href="{{ url('/#industries') }}" class="{{ $navLink(false) }}">Industries</a>
            <a href="{{ route('news') }}" class="{{ $navLink(request()->routeIs('news', 'news.show')) }}">News & articles</a>
            <a href="{{ route('contact') }}" class="{{ $navLink(request()->routeIs('contact')) }}">Contact</a>
        </nav>

        <div class="order-2 ml-auto flex items-center gap-2 lg:order-3 lg:ml-0">
            <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-primary px-3 py-2 text-xs font-semibold text-ink transition hover:bg-primary">
                Request a quotation
                <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
            </a>
            <button type="button" data-menu-toggle class="grid h-10 w-10 place-items-center rounded-0 border border-line transition-all duration-300 lg:hidden" aria-expanded="false" aria-controls="site-menu">
                <span class="sr-only">Menu</span>
                <i data-lucide="menu" class="menu-icon-open h-5 w-5"></i>
                <i data-lucide="x" class="menu-icon-close h-5 w-5"></i>
            </button>
        </div>
    </div>
</header>
