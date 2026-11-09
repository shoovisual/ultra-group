@props([
    'name',
    'category',
    'label',
    'price',
    'image',
    'blurb',
    'index' => 0,
    'slug' => null,
    'varieties' => [],
])

@php
    $url = filled($slug) ? route('product', $slug) : null;
@endphp

<article
    data-product
    data-index="{{ $index }}"
    data-category="{{ $category }}"
    data-name="{{ strtolower($name) }}"
    data-price="{{ $price }}"
    {{ $attributes->class('is-skeleton relative flex h-full flex-col border border-line bg-white') }}
>
    <div class="product-skeleton flex-col" aria-hidden="true">
        <div class="border-b border-line px-8 py-10">
            <div class="skeleton-block aspect-square w-full"></div>
        </div>
        <div class="flex flex-1 flex-col px-6 pt-6 pb-5">
            <div class="skeleton-block h-7 w-28 rounded-full"></div>
            <div class="skeleton-block mt-4 h-7 w-4/5"></div>
            <div class="skeleton-block mt-4 h-3.5 w-full"></div>
            <div class="skeleton-block mt-2 h-3.5 w-11/12"></div>
            <div class="skeleton-block mt-2 h-3.5 w-2/3"></div>
            <div class="mt-auto pt-8">
                <div class="skeleton-block h-8 w-40"></div>
                <div class="skeleton-block mt-5 h-12 w-full"></div>
            </div>
        </div>
    </div>
    <div class="product-card-body flex h-full flex-1 flex-col">
    <div class="overflow-hidden bg-white border-b border-line px-8 py-10">
        @if ($url)
            <a href="{{ $url }}" class="block">
                <img data-card-photo data-src="{{ asset('images/products/'.$image) }}" alt="{{ $name }}" decoding="async" class="mx-auto aspect-square w-full object-contain transition duration-300 hover:scale-105">
            </a>
        @else
            <img data-card-photo data-src="{{ asset('images/products/'.$image) }}" alt="{{ $name }}" decoding="async" class="mx-auto aspect-square w-full object-contain">
        @endif
        <noscript><img src="{{ asset('images/products/'.$image) }}" alt="{{ $name }}" class="mx-auto aspect-square w-full object-contain"></noscript>
    </div>
    <div class="flex flex-1 flex-col px-6 pt-6 pb-5">
        <p class="text-[12px] font-medium text-primary bg-primary/10 rounded-full px-4 py-1 border border-primary w-fit">{{ $label }}</p>
        <h3 class="mt-3 text-2xl font-bold tracking-[-0.03em]">
            @if ($url)
                <a href="{{ $url }}" class="hover:underline hover:underline-offset-4">{{ $name }}</a>
            @else
                {{ $name }}
            @endif
        </h3>
        <p class="mt-4 text-sm leading-relaxed text-[#6b6b6b]">{{ $blurb }}</p>
        <div class="mt-auto pt-8">
            <p class="mt-2 text-2xl font-bold tracking-[-0.03em]">TZS {{ number_format($price) }}</p>
            <x-quote-button :name="$name" :image="$image" :varieties="$varieties" :slug="$slug" class="mt-5 w-full" />
        </div>
    </div>
    </div>
</article>
