@extends('layouts.master')

@section('title', $article->title.' — Ultra Solutions')
@section('description', $article->excerpt ?: $article->title)

@section('content')
    <main>
        <article>
            <header class="border-b border-[#eceae4]">
                <div class="mx-auto max-w-3xl px-6 py-12 lg:px-8 lg:py-16">
                    <p class="text-sm text-[#6b6b6b]">
                        <a href="{{ route('home') }}" class="hover:text-ink">Home</a>
                        <span aria-hidden="true"> / </span>
                        <a href="{{ route('news') }}" class="hover:text-ink">News and articles</a>
                    </p>
                    <p class="mt-8 text-[11px] font-semibold tracking-[0.16em] text-[#8a8a8a] uppercase">{{ $article->category }} · {{ $article->published_at->format('j F Y') }}</p>
                    <h1 class="mt-4 text-4xl font-semibold tracking-[-0.04em] text-balance sm:text-5xl sm:leading-[1.05]">{{ $article->title }}</h1>
                    @if ($article->excerpt)
                        <p class="mt-5 text-lg leading-relaxed text-[#5c5c5c]">{{ $article->excerpt }}</p>
                    @endif
                </div>
            </header>

            <img src="{{ $article->imageUrl() }}" alt="" class="mx-auto aspect-[16/7] w-full max-w-7xl object-cover">

            <div class="mx-auto max-w-3xl space-y-5 px-6 py-12 text-[15px] leading-relaxed text-[#3d3d3d] lg:px-8 lg:py-16">
                @foreach ($article->paragraphs() as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
                <a href="{{ route('news') }}" class="inline-flex items-center gap-2 pt-4 text-sm font-semibold hover:underline">
                    <i data-lucide="arrow-left" class="h-4 w-4"></i>
                    All news and articles
                </a>
            </div>
        </article>

        @if ($related->isNotEmpty())
            <section class="border-t border-[#eceae4]">
                <div class="mx-auto grid max-w-7xl gap-10 px-6 py-14 sm:grid-cols-2 lg:px-8">
                    @foreach ($related as $item)
                        <a href="{{ route('news.show', $item) }}" class="group">
                            <p class="text-[11px] font-semibold tracking-[0.16em] text-[#8a8a8a] uppercase">{{ $item->category }}</p>
                            <h2 class="mt-2 text-2xl font-semibold tracking-[-0.03em] group-hover:underline">{{ $item->title }}</h2>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </main>
@endsection
