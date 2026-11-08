@extends('layouts.master')

@section('title', 'Ultra Solutions — Our solutions')
@section('description', 'Personal protective equipment, industrial and corporate workwear, and custom uniforms for teams across Tanzania.')

@section('content')
    @php
        $icons = [
            'Head protection' => 'hard-hat',
            'Eye & face protection' => 'glasses',
            'Hearing protection' => 'ear',
            'Respiratory protection' => 'wind',
            'Hand protection' => 'hand',
            'Protective clothing' => 'shirt',
            'Safety footwear' => 'footprints',
            'High-visibility workwear' => 'person-standing',
            'General workwear' => 'briefcase',
        ];
        $splitItem = function (string $item) {
            $parts = explode(':', $item, 2);

            return count($parts) === 2 ? [trim($parts[0]), trim($parts[1])] : [null, $item];
        };
    @endphp

    <main>
        <x-inner-hero
            :breadcrumb="[['label' => 'Home', 'href' => route('home')], ['label' => 'Our solutions']]"
            eyebrow="What we do"
            title="{{ $solutions->count() === 3 ? 'Three capabilities. One dependable partner.' : 'Our capabilities. One dependable partner.' }}"
        >
            From everyday protection to a complete workforce uniform programme, find the right starting point for your organization.
        </x-inner-hero>

        <nav class="border-b border-[#eceae4] bg-white" aria-label="Solutions">
            <ul class="mx-auto grid max-w-7xl sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($solutions as $solution)
                    <li @class(['border-[#eceae4]', 'sm:border-r' => ! $loop->last, 'border-b sm:border-b-0' => ! $loop->last])>
                        <a href="#{{ $solution->slug }}" class="flex h-full items-start gap-4 px-6 py-6 transition hover:bg-off-white lg:px-8">
                            <span class="text-sm font-medium text-[#9a9a9a]">{{ $solution->number }}</span>
                            <span>
                                <span class="block text-sm font-semibold">{{ $solution->title }}</span>
                                <span class="mt-1 block text-xs leading-relaxed text-[#6b6b6b]">{{ $solution->card_body }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        @foreach ($solutions as $solution)
            @php $variant = $loop->iteration % 3; @endphp

            @if ($variant === 1)
                <section id="{{ $solution->slug }}" class="scroll-mt-24 mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-24">
                    <div class="grid items-start gap-10 lg:grid-cols-2 lg:gap-16">
                        <div>
                            <img src="{{ $solution->imageUrl() }}" alt="{{ $solution->title }}" class="aspect-[4/3] w-full object-cover">
                        </div>
                        <div>
                            <x-section-header>{{ $solution->eyebrow }}</x-section-header>
                            <h2 class="mt-5 max-w-md text-4xl font-semibold tracking-[-0.04em] text-balance sm:text-5xl sm:leading-[1.05]">{{ $solution->heading }}</h2>
                            <p class="mt-5 max-w-md text-sm leading-relaxed text-[#6b6b6b]">{{ $solution->body }}</p>
                            @if ($solution->card_tags)
                                <p class="mt-5 text-xs leading-relaxed text-[#8a8a8a]">{{ implode(' • ', $solution->card_tags) }}</p>
                            @endif
                            <div class="mt-8 flex flex-wrap items-center gap-x-6 gap-y-3">
                                <a href="{{ $solution->ctaUrl() }}" class="inline-flex items-center gap-2 bg-ink px-5 py-3 text-sm font-semibold text-white transition hover:bg-black">
                                    {{ $solution->cta_label ?: 'Talk to our team' }}
                                    <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                                </a>
                                <a href="{{ route('contact') }}" class="text-sm font-semibold hover:underline">Discuss your needs</a>
                            </div>
                            @if ($solution->slug === 'ppe' && $ppePhone)
                                <p class="mt-5 text-xs text-[#8a8a8a]">PPE enquiries: <a href="{{ $ppePhoneHref }}" class="hover:text-ink">{{ $ppePhone }}</a></p>
                            @endif
                        </div>
                    </div>
                    @if ($solution->items)
                        <ul class="mt-12 grid border border-line sm:grid-cols-3">
                            @foreach ($solution->items as $item)
                                <li @class([
                                    'border-line p-6 sm:p-7',
                                    'border-b last:border-b-0',
                                    'sm:border-r' => $loop->iteration % 3 !== 0,
                                    'sm:border-b-0' => $loop->iteration > count($solution->items) - (count($solution->items) % 3 ?: 3),
                                ])>
                                    <i data-lucide="{{ $icons[$item] ?? 'shield-check' }}" class="h-6 w-6 text-[#e39a12]"></i>
                                    <h3 class="mt-4 text-sm font-medium text-ink">{{ $item }}</h3>
                                </li>
                            @endforeach
                        </ul>
                        <p class="mt-4 flex items-center justify-end gap-2 text-xs text-[#6b6b6b]">
                            <span class="h-1.5 w-1.5 shrink-0 bg-[#e39a12]" aria-hidden="true"></span>
                            Tell us the task. We'll help identify fit-for-purpose options.
                        </p>
                    @endif
                </section>
            @elseif ($variant === 2)
                <section id="{{ $solution->slug }}" class="scroll-mt-24 grid bg-ink text-white lg:grid-cols-2">
                    <div class="relative min-h-112 lg:min-h-160">
                        <img src="{{ $solution->imageUrl() }}" alt="{{ $solution->title }}" class="absolute inset-0 h-full w-full object-cover">
                    </div>
                    <div class="workwear-copy flex flex-col justify-center">
                        <x-section-header color="#F5B400">{{ $solution->eyebrow }}</x-section-header>
                        <h2 class="mt-5 max-w-lg text-4xl font-semibold tracking-[-0.04em] text-balance sm:text-5xl sm:leading-[1.05]">{{ $solution->heading }}</h2>
                        <p class="mt-5 max-w-lg text-sm leading-relaxed text-white/70">{{ $solution->body }}</p>
                        @if ($solution->items)
                            <ul class="mt-8 max-w-xl border-b border-white/15 text-sm">
                                @foreach ($solution->items as $item)
                                    <li class="flex items-center gap-3 border-t border-white/15 py-3.5">
                                        <span class="h-1.5 w-1.5 shrink-0 bg-primary" aria-hidden="true"></span>
                                        {{ $item }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                        <a href="{{ $solution->ctaUrl() }}" class="mt-8 inline-flex w-fit items-center gap-2 bg-primary px-5 py-3 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">
                            {{ $solution->cta_label ?: 'Talk to our team' }}
                            <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                        </a>
                    </div>
                </section>
            @else
                <section id="{{ $solution->slug }}" class="scroll-mt-24 bg-off-white">
                    <div class="mx-auto grid max-w-7xl items-center gap-10 px-6 py-16 lg:grid-cols-2 lg:gap-16 lg:px-8 lg:py-24">
                        <div>
                            <x-section-header>{{ $solution->eyebrow }}</x-section-header>
                            <h2 class="mt-5 max-w-lg text-4xl font-semibold tracking-[-0.04em] text-balance sm:text-5xl sm:leading-[1.05]">{{ $solution->heading }}</h2>
                            <p class="mt-5 max-w-lg text-sm leading-relaxed text-[#6b6b6b]">{{ $solution->body }}</p>
                            @if ($solution->items)
                                <dl class="mt-8 max-w-xl border-b border-[#e3e1db] text-sm">
                                    @foreach ($solution->items as $item)
                                        @php [$label, $body] = $splitItem($item); @endphp
                                        <div class="grid gap-1 border-t border-[#e3e1db] py-4 sm:grid-cols-[11rem_1fr] sm:gap-8">
                                            @if ($label)
                                                <dt class="font-semibold">{{ $label }}</dt>
                                                <dd class="text-[#6b6b6b]">{{ ucfirst($body) }}</dd>
                                            @else
                                                <dd class="text-[#6b6b6b] sm:col-span-2">{{ $body }}</dd>
                                            @endif
                                        </div>
                                    @endforeach
                                </dl>
                            @endif
                            <a href="{{ $solution->ctaUrl() }}" class="mt-8 inline-flex w-fit items-center gap-2 bg-primary px-5 py-3 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">
                                {{ $solution->cta_label ?: 'Talk to our team' }}
                                <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                            </a>
                        </div>
                        <img src="{{ $solution->imageUrl() }}" alt="{{ $solution->title }}" class="aspect-[4/3] w-full object-cover">
                    </div>
                </section>
            @endif
        @endforeach

        <section class="bg-ink text-white">
            <div class="mx-auto flex max-w-7xl flex-col gap-8 px-6 py-14 sm:flex-row sm:items-end sm:justify-between lg:px-8">
                <div class="max-w-xl">
                    <x-section-header color="#F5B400">Start with the task</x-section-header>
                    <h2 class="mt-5 text-3xl font-semibold tracking-[-0.04em] sm:text-4xl">Not sure where to start?</h2>
                    <p class="mt-4 text-sm leading-relaxed text-white/70">Tell us the task, workplace hazards and team requirements. We'll help you explore suitable options.</p>
                </div>
                <div class="flex flex-col items-start gap-3">
                    <a href="{{ route('contact') }}" class="inline-flex items-center gap-2 bg-primary px-5 py-3 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">
                        Talk to our team
                        <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                    </a>
                    <a href="{{ $phoneHref }}" class="text-sm font-semibold text-white/80 hover:text-white">{{ $phone }}</a>
                </div>
            </div>
        </section>
    </main>
@endsection
