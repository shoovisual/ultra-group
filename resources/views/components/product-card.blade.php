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
    {{ $attributes->class('flex h-full flex-col border border-line bg-white') }}
>
    <div class="overflow-hidden bg-white border-b border-line px-8 py-10">
        @if ($url)
            <a href="{{ $url }}" class="block">
                <img src="{{ asset('images/products/'.$image) }}" alt="{{ $name }}" class="mx-auto aspect-square w-full object-contain transition duration-300 hover:scale-105">
            </a>
        @else
            <img src="{{ asset('images/products/'.$image) }}" alt="{{ $name }}" class="mx-auto aspect-square w-full object-contain">
        @endif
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
</article>
