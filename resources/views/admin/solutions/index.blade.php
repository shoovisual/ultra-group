@extends('layouts.admin')

@section('title', 'Our solutions')
@section('subtitle', 'Capability sections shown on the homepage and the Our solutions page.')

@section('actions')
    <a href="{{ route('solutions') }}" target="_blank" class="text-sm text-[#6b6b6b] hover:text-ink">View page</a>
    <a href="{{ route('admin.solutions.create') }}" class="inline-flex items-center gap-2 bg-primary px-4 py-2.5 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">
        <i data-lucide="plus" class="h-4 w-4"></i>
        Add solution
    </a>
@endsection

@section('content')
    <div class="grid gap-4 lg:grid-cols-3">
        @foreach ($solutions as $solution)
            <article class="flex flex-col bg-white">
                <img src="{{ $solution->imageUrl() }}" alt="" class="aspect-[4/3] w-full object-cover">
                <div class="flex flex-1 flex-col p-5">
                    <p class="text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">{{ $solution->number }} · #{{ $solution->slug }}</p>
                    <h2 class="mt-2 text-lg font-bold tracking-[-0.02em]">{{ $solution->title }}</h2>
                    <p class="mt-2 text-sm text-[#6b6b6b]">{{ $solution->heading }}</p>
                    <p class="mt-3 text-xs text-[#8a8a8a]">{{ count($solution->items ?? []) }} list items · CTA “{{ $solution->cta_label }}”</p>
                    <a href="{{ route('admin.solutions.edit', $solution) }}" class="mt-auto inline-flex items-center gap-2 pt-5 text-sm font-semibold hover:underline">
                        Edit section
                        <i data-lucide="arrow-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </article>
        @endforeach
    </div>
@endsection
