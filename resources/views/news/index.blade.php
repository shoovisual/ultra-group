@extends('layouts.master')

@section('title', 'Ultra Solutions — News and articles')
@section('description', 'Notes from Ultra Solutions on PPE, workwear and uniforms for teams in Tanzania.')

@section('content')
    <main>
        <x-inner-hero
            :breadcrumb="[['label' => 'Home', 'href' => route('home')], ['label' => 'News and articles']]"
            eyebrow="News and articles"
            title="From the work, not the catalogue."
        >
            Short notes on protection, workwear and uniforms: how a specification is chosen, and what keeps it useful after the first delivery.
        </x-inner-hero>

        <section class="mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-20">
            @if ($articles->isEmpty())
                <p class="text-sm text-[#6b6b6b]">No articles have been published yet.</p>
            @else
                <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($articles as $article)
                        <article>
                            <a href="{{ route('news.show', $article) }}" class="group block">
                                <img src="{{ $article->imageUrl() }}" alt="" class="aspect-[4/3] w-full object-cover">
                                <p class="mt-5 text-[11px] font-semibold tracking-[0.16em] text-[#8a8a8a] uppercase">{{ $article->category }} · {{ $article->published_at->format('j M Y') }}</p>
                                <h2 class="mt-3 text-2xl font-semibold tracking-[-0.03em] group-hover:underline">{{ $article->title }}</h2>
                                @if ($article->excerpt)
                                    <p class="mt-3 text-sm leading-relaxed text-[#6b6b6b]">{{ $article->excerpt }}</p>
                                @endif
                                <span class="mt-4 inline-flex items-center gap-2 text-sm font-semibold">
                                    Read
                                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                                </span>
                            </a>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>
@endsection
