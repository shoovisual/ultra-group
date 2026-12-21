@extends('layouts.master')

@section('title', 'Ultra Solutions News and articles')
@section('description', 'Notes from Ultra Solutions on PPE, workwear and uniforms for teams in Tanzania.')

@section('content')
    <main>
        <x-inner-hero
            :breadcrumb="[['label' => 'Home', 'href' => route('home')], ['label' => 'News and articles']]"
            eyebrow="News & articles"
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
                            <a href="{{ route('news.show', $article) }}" class="group border-b border-primary py-2 block">
                                <x-lazy-image :src="$article->imageUrl()" alt="" class="aspect-4/3 w-full" />
                                <p class="mt-5 text-[11px] font-semibold text-[#8a8a8a] uppercase">{{ $article->category }} · {{ $article->published_at->format('j M Y') }}</p>
                                <h2 class="mt-3 text-2xl font-semibold group-hover:underline">{{ $article->title }}</h2>
                                {{-- @if ($article->excerpt)
                                    <p class="mt-3 text-sm leading-relaxed text-[#6b6b6b]">{{ $article->excerpt }}</p>
                                @endif --}}
                                <span class="mt-5 inline-flex items-center text-muted justify-between w-full gap-2 text-md font-medium">
                                    Read More
                                    <span class="bg-primary text-ink p-2 h-9.5 w-9.5 flex items-center justify-center rounded-full"><i data-lucide="arrow-up-right" class="h-4.5 w-4.5 group-hover:h-6 group-hover:w-6 transition-all"></i></span>
                                </span>
                            </a>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </main>
@endsection
