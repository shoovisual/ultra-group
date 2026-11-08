@extends('layouts.master')

@section('title', 'Ultra Solutions — Products')
@section('description', 'Personal protective equipment and workwear supplied by Ultra Solutions in Tanzania.')

@section('content')
    <main>
        <x-inner-hero
            :breadcrumb="[['label' => 'Home', 'href' => route('home')], ['label' => 'Products']]"
            title="Protection for the job. Options for your team."
        >
            Explore a curated selection from our catalogue: dependable PPE, workwear and rainwear for organisations across Tanzania. Prices exclude VAT. <a href="{{ route('contact') }}" class="font-semibold text-white underline underline-offset-4">Request a quotation</a>.
        </x-inner-hero>

        <section class="mx-auto grid max-w-7xl gap-10 px-6 py-10 lg:grid-cols-[16rem_1fr] lg:px-8" data-catalog>
            <aside>
                <p class="text-[11px] font-semibold tracking-[0.16em] text-[#8a8a8a] uppercase">Browse by category</p>
                <ul class="mt-3">
                    @foreach ($filters as $key => $label)
                        <li>
                            <button type="button" data-category-filter="{{ $key }}" class="flex w-full items-center justify-between border-b border-line px-4 py-3.5 text-left text-sm font-medium text-ink {{ $key === 'all' ? 'is-active' : '' }}">
                                <span>{{ $label }}</span>
                                <span data-filter-count class="tabular-nums text-[#8a8a8a]">{{ $counts[$key] ?? 0 }}</span>
                            </button>
                        </li>
                    @endforeach
                </ul>
                <article class="mt-8 bg-[#f3f2ee] px-6 py-7">
                    <i data-lucide="message-square" class="h-6 w-6"></i>
                    <h2 class="mt-5 text-[1.65rem] font-bold leading-[1.15] tracking-[-0.03em]">Not sure where to start?</h2>
                    <p class="mt-4 text-sm leading-relaxed text-[#6b6b6b]">Tell us the task, workplace hazards and team requirements. We'll help you explore suitable options.</p>
                    <a href="{{ route('contact') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-bold text-ink">
                        Talk to our team
                        <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                    </a>
                    <a href="{{ $phoneHref }}" class="mt-3 block text-sm text-[#6b6b6b]">{{ $phone }}</a>
                </article>
                <div class="mt-8">
                    <h2 class="text-lg font-bold tracking-[-0.02em]">Looking for something else?</h2>
                    <p class="mt-3 text-sm leading-relaxed text-[#6b6b6b]">Ask about goggles, face shields, welding helmets, specialist gloves, gas detection equipment, thermal jackets and chemical suits.</p>
                </div>
            </aside>

            <div>
                <div class="flex flex-col gap-4 border-b border-[#eceae4] pb-4 sm:flex-row sm:items-center sm:justify-between">
                    <p class="text-sm text-[#5e5c57]"><span data-product-count>{{ count($products) }}</span> products · <span data-selected-count>0</span> selected</p>
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                        <label class="sr-only" for="product-search">Search products</label>
                        <input id="product-search" data-product-search type="search" placeholder="Search catalogue" class="h-10 rounded-md border border-[#e4e2dc] bg-white px-3 text-sm outline-none focus:border-ink">
                        <label class="sr-only" for="product-sort">Sort products</label>
                        <select id="product-sort" data-product-sort class="h-10 rounded-md border border-[#e4e2dc] bg-white px-3 text-sm outline-none focus:border-ink">
                            <option value="catalogue">Sort: Catalogue order</option>
                            <option value="price-asc">Price: Low to high</option>
                            <option value="price-desc">Price: High to low</option>
                        </select>
                    </div>
                </div>

                <div data-product-grid class="mt-6 grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($products as $product)
                        <x-product-card
                            :name="$product['name']"
                            :category="$product['category']"
                            :label="$product['label']"
                            :price="$product['price']"
                            :image="$product['image']"
                            :blurb="$product['blurb']"
                            :slug="$product['slug']"
                            :varieties="$product['varieties']"
                            :index="$loop->index"
                        />
                    @endforeach
                </div>
                <p data-product-empty hidden class="mt-10 text-sm text-[#5e5c57]">No products match that search. Try another name, or talk to the team.</p>
                <p class="mt-8 text-xs leading-relaxed text-[#8a8680]">Prices are a guide for budgeting and can vary with specification, branding and quantity. VAT is excluded. Request a quotation for a confirmed price.</p>
            </div>
        </section>

        <section class="border-t border-[#eceae4] bg-[#f7f6f3]">
            <div class="mx-auto grid max-w-7xl items-center gap-8 px-6 py-12 lg:grid-cols-[16rem_1fr_auto] lg:px-8">
                <img src="{{ asset('images/home/folding.jpg') }}" alt="Navy workwear being folded" class="aspect-[4/3] w-full rounded-lg object-cover">
                <div>
                    <x-section-header>From one conversation</x-section-header>
                    <h2 class="mt-3 text-3xl font-extrabold tracking-[-0.03em]">One brief. PPE, workwear and your identity.</h2>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-[#5e5c57]">Bring the task, the hazards and the team size. We will come back with a practical range — products, sizes and, where you need it, branding.</p>
                </div>
                <a href="{{ route('contact') }}" class="inline-flex w-fit items-center gap-2 rounded-md bg-primary px-5 py-3 text-sm font-semibold text-ink transition hover:bg-primary">Discuss your requirements</a>
            </div>
        </section>
    </main>

    <x-quote-modal />
@endsection
