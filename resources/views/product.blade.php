@extends('layouts.master')

@section('title', $product['name'].' — Ultra Solutions')
@section('description', $product['blurb'])

@section('content')
    <main>
        <div class="border-b border-[#eceae4]">
            <div class="mx-auto flex max-w-7xl flex-wrap items-center gap-x-2 px-6 py-4 text-sm text-[#6b6b6b] lg:px-8">
                <a href="{{ route('home') }}" class="hover:text-ink">Home</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('products') }}" class="hover:text-ink">Products</a>
                <span aria-hidden="true">/</span>
                <span class="text-ink">{{ $product['name'] }}</span>
            </div>
        </div>

        <section class="mx-auto grid max-w-7xl items-start gap-10 px-6 py-12 lg:grid-cols-2 lg:gap-16 lg:px-8 lg:py-16">
            <div class="border border-[#ddddd4] px-8 py-10 sm:px-12 sm:py-14">
                <img src="{{ asset('images/products/'.$product['image']) }}" alt="{{ $product['name'] }}" class="mx-auto aspect-square w-full object-contain">
            </div>

            <div class="lg:pt-4">
                <p class="text-[12px] font-medium text-primary bg-primary/10 rounded-full px-4 py-1 border border-primary w-fit">{{ $product['label'] }}</p>
                <h1 class="mt-3 text-3xl font-bold tracking-[-0.04em] text-balance sm:text-3xl sm:leading-[1.05]">{{ $product['name'] }}</h1>
                <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-2 text-sm">
                    <p class="inline-flex items-center gap-1 text-[#9a9a9a]">
                        <span>{{ $product['sku'] }}</span>
                        <button type="button" data-copy-code="{{ $product['sku'] }}" class="inline-flex h-8 items-center gap-1 px-1 text-[#9a9a9a] hover:text-ink" aria-label="Copy product code {{ $product['sku'] }}">
                            <i data-lucide="copy" class="h-3.5 w-3.5"></i>
                            <span data-copy-status class="text-xs text-ink"></span>
                        </button>
                    </p>
                    <span class="flex items-center">
                        <img src="{{ asset('images/ico-chat-red.gif') }}" width="20" class="mr-2" alt="">
                        <a href="{{ $whatsappHref }}" target="_blank" rel="noopener" class="text-ink hover:underline">Chat with an expert</a>
                    </span>
                </div>
                <p class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-sm text-[#5c5c5c]">
                    <span class="inline-flex items-center gap-0.5 text-primary" aria-hidden="true">
                        @foreach (range(1, $product['score']) as $star)
                            <i data-lucide="star" class="h-4 w-4 fill-primary"></i>
                        @endforeach
                    </span>
                    <span class="sr-only">{{ $product['score'] }} out of 5</span>
                    <span>{{ $product['ratings'] }} Ratings</span>
                    <span>{{ $product['reviews'] }} Reviews</span>
                    <span>{{ $product['score'] }} out of 5 ({{ $product['recommend'] }}%) customers recommend this product</span>
                </p>
                <p class="mt-5 max-w-xl text-sm leading-relaxed text-[#6b6b6b] sm:text-base">{{ $product['summary'] }}</p>

                <ul class="mt-8 max-w-xl border-b border-line text-sm">
                    @foreach ($product['details'] as $detail)
                        <li class="flex items-center gap-3 border-t border-line py-3.5">
                            <span class="h-1.5 w-1.5 shrink-0 bg-primary" aria-hidden="true"></span>
                            {{ $detail }}
                        </li>
                    @endforeach
                </ul>

                <div class="mt-8">
                    <p class="mt-2 text-3xl font-bold tracking-[-0.03em]">TZS {{ number_format($product['price']) }}</p>
                    <p class="mt-2 max-w-md text-xs leading-relaxed text-[#8a8a8a]">A guide for budgeting. VAT is excluded, and the confirmed price depends on specification, branding and quantity.</p>
                </div>

                <x-quote-button :name="$product['name']" :image="$product['image']" :varieties="$product['varieties']" :slug="$product['slug']" class="mt-6 w-full max-w-md" />
                <a href="{{ $phoneHref }}" class="mt-4 inline-flex text-sm text-[#6b6b6b] hover:text-ink">Or call {{ $phone }}</a>
            </div>
        </section>

        @if (count($related))
            <section class="border-t border-[#eceae4]">
                <div class="mx-auto max-w-7xl px-6 py-14 lg:px-8">
                    <h2 class="text-3xl font-semibold tracking-[-0.03em]">More in {{ $categoryLabel }}</h2>
                    <div class="mt-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($related as $item)
                            <x-product-card
                                :name="$item['name']"
                                :category="$item['category']"
                                :label="$item['label']"
                                :price="$item['price']"
                                :image="$item['image']"
                                :blurb="$item['blurb']"
                                :slug="$item['slug']"
                                :varieties="$item['varieties']"
                                :index="$loop->index"
                            />
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
    </main>

    <x-quote-modal />
@endsection
