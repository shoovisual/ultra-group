@extends('layouts.master')

@section('title', 'Ultra Solutions About us')
@section('description', 'A Tanzanian-owned partner for protective equipment, workwear, and the people who wear them.')

@section('content')
    <main>
        <x-inner-hero
            breadcrumb="About us / Who we are"
            eyebrow="Who we are"
            color="ffffff"
            title="A local partner. A people-first purpose."
        >
            Ultra Solutions is a Tanzanian-owned company supplying protective equipment, workwear, and the practical support that keeps both in use. We stay close to the teams who wear what we supply.
        </x-inner-hero>

        <section id="approach" class="mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-24">
            <div class="grid items-start gap-5 lg:grid-cols-5 lg:gap-5">
                <div class="lg:col-span-2">
                    <x-section-header>Why we exist</x-section-header>
                    <h2 class="mt-5 max-w-xl text-4xl font-semibold tracking-[-0.04em] text-balance sm:text-5xl sm:leading-[1.05]">Dependable safety solutions. Closer to the people who need them.</h2>
                </div>
                <div class="space-y-5 col-span-3 text-[15px] leading-relaxed text-[#5c5c5c] lg:pt-1">
                    <p class="text-lg">Ultra Solutions Limited is a Tanzanian-owned company serving organizations across Tanzania with health, safety, personal protective equipment and workforce solutions.</p>
                    <p>We were established to make dependable safety solutions more accessible in Tanzania. To us, safety is more than compliance: it means protecting people, strengthening organizations and enabling everyone to perform with confidence.</p>
                    <p>Our approach combines quality products, practical expertise, responsive service and long-term value from industrial and corporate workwear to uniforms shaped around your team.</p>
                </div>
            </div>

            <div class="mt-14 grid gap-6 md:grid-cols-2 lg:mt-16">
                <article class="bg-off-white p-6">
                    <x-section-header>Our mission</x-section-header>
                    <h3 class="mt-5 text-[1.375rem] font-medium leading-snug tracking-[-0.02em]">Protect people. Enable better performance.</h3>
                    <p class="mt-4 max-w-md text-sm leading-relaxed text-[#5c5c5c]">To protect people and enable organizations to perform better through reliable, practical and sustainable health, safety and workforce solutions.</p>
                </article>
                <article class="bg-off-white p-6">
                    <x-section-header>Our vision</x-section-header>
                    <h3 class="mt-5 max-w-sm text-[1.375rem] font-medium leading-snug tracking-[-0.02em]">A future of safer, more productive workplaces.</h3>
                    <p class="mt-4 max-w-md text-sm leading-relaxed text-[#5c5c5c]">To become Tanzania's most trusted partner in safer, productive and sustainable workplaces. This is the ambition guiding our growth.</p>
                </article>
            </div>
        </section>

        <section class="bg-[#f6f5f2]">
            <div class="mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-24">
                <x-section-header>What we stand for</x-section-header>
                <h2 class="mt-5 max-w-3xl text-4xl font-semibold tracking-[-0.04em] text-balance sm:text-5xl sm:leading-[1.05]">Our values, in everyday decisions.</h2>
                <ul class="mt-12 grid sm:grid-cols-2 lg:grid-cols-3 lg:gap-x-12">
                    @foreach ([
                        ['shield', 'Safety First', 'People and their wellbeing come before everything else. We begin with the risks of the job.'],
                        ['handshake', 'Reliability', 'Dependable products, clear communication and responsive service build lasting confidence.'],
                        ['badge-check', 'Quality', 'We focus on practical, fit-for-purpose choices that bring value beyond the initial purchase.'],
                        ['user-check', 'Responsibility', 'We consider how our choices affect people, workplaces, communities and resources.'],
                        ['refresh-cw', 'Continuous Improvement', 'We learn from experience and feedback, then refine the way we work.'],
                        ['heart-handshake', 'Customer Partnership', 'We listen, understand and collaborate rather than simply sell products.'],
                    ] as [$icon, $title, $body])
                        <li class="border-t border-[#e3e1db] py-7">
                            <span class="bg-primary/30 rounded-0 text-ink h-15 w-15 flex items-center justify-center"><i data-lucide="{{ $icon }}" class="text-ink h-8 w-8"></i></span>
                            <h3 class="mt-4 text-lg font-bold tracking-[-0.02em]">{{ $title }}</h3>
                            <p class="mt-2 max-w-sm text-sm leading-relaxed text-[#6a6a6a]">{{ $body }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="grid bg-ink text-white lg:grid-cols-2">
            <div class="relative min-h-112 lg:min-h-160">
                <x-lazy-image :src="asset('images/home/workwear-tailor.jpg')" alt="A tailor cutting navy fabric on a wooden table in a sewing workshop" class="absolute inset-0 h-full w-full" />
            </div>
            <div class="workwear-copy flex flex-col justify-center">
                <x-section-header color="#F5B400">Local know-how. Practical solutions.</x-section-header>
                <h2 class="mt-5 max-w-xl text-4xl font-medium tracking-[-0.04em] text-balance sm:text-5xl sm:leading-[1.05]">Made around your work. Shaped around your team.</h2>
                <p class="mt-5 max-w-xl text-sm leading-relaxed text-white/70">Our local tailoring capability connects fit, function and identity. We work with your measurements, work environment and job-specific details to develop practical uniforms and workwear.</p>
                <ul class="mt-8 max-w-xl border-b border-[#c6a15a]/70 text-sm">
                    @foreach ([
                        'Custom measurements, pockets and reinforced stitching',
                        'Industrial, corporate and team uniform programmes',
                        'In-house embroidery, screen printing and heat transfer',
                    ] as $item)
                        <li class="flex items-center gap-3 border-t border-[#c6a15a]/70 py-3.5">
                            <span class="h-1.5 w-1.5 shrink-0 bg-primary" aria-hidden="true"></span>
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('contact') }}" class="mt-8 inline-flex w-fit items-center gap-2 bg-primary px-5 py-3 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">
                    Discuss custom uniforms
                    <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                </a>
            </div>
        </section>

        <section class="mx-auto max-w-7xl px-6 py-16 lg:px-8 lg:py-24">
            <div class="grid items-end gap-8 lg:grid-cols-[1.15fr_0.85fr]">
                <div>
                    <x-section-header>How we work together</x-section-header>
                    <h2 class="mt-5 max-w-xl text-4xl font-semibold tracking-[-0.04em] text-balance sm:text-5xl sm:leading-[1.05]">A relationship that goes beyond supply.</h2>
                </div>
                <p class="max-w-lg text-sm leading-relaxed text-[#6b6b6b] lg:justify-self-end lg:pb-1 lg:text-right">Every organization is different. Our process turns your operational needs into considered recommendations, with support beyond the point of sale.</p>
            </div>
            <ol class="mt-14 grid gap-x-8 gap-y-12 md:grid-cols-3">
                @foreach ([
                    ['01', 'Understand', 'Listen to your people, tasks and operational needs.'],
                    ['02', 'Assess', 'Consider the environment, hazards and practical realities of your workplace.'],
                    ['03', 'Recommend', 'Identify suitable products, workwear and tailoring options.'],
                    ['04', 'Deliver', 'Coordinate the agreed supply or uniform programme.'],
                    ['05', 'Support', 'Stay connected as your requirements and people\'s needs evolve.'],
                    ['06', 'Improve', 'Use feedback to refine fit, functionality and long-term value.'],
                ] as [$number, $title, $body])
                    <li>
                        <div class="flex items-center gap-3">
                            <span class="text-xl font-bold tracking-[-0.03em]">{{ $number }}</span>
                            <span class="h-px flex-1 bg-[#e3e1db]"></span>
                            <span class="h-1.5 w-1.5 shrink-0 bg-primary" aria-hidden="true"></span>
                        </div>
                        <h3 class="mt-5 text-base font-bold">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-[#6b6b6b]">{{ $body }}</p>
                    </li>
                @endforeach
            </ol>
        </section>

        <section id="growth" class="bg-off-white">
            <div class="mx-auto grid max-w-7xl gap-12 px-6 py-16 lg:grid-cols-[0.9fr_1.1fr] lg:px-8 lg:py-24">
                <div>
                    <x-section-header>Responsible growth</x-section-header>
                    <h2 class="mt-4 max-w-md text-4xl font-semibold tracking-[-0.035em] text-balance sm:text-5xl sm:leading-[1.05]">Growing responsibly. Building lasting value.</h2>
                    <p class="mt-5 max-w-md text-sm leading-relaxed text-muted">We grow by staying useful to the organisations we already serve: better specification, steadier supply, and workwear that lasts.</p>
                </div>
                <ul class="space-y-8">
                    @foreach ([
                        ['Stronger local capacity', 'Stock, sizing, and follow-through held closer to the teams who need them.'],
                        ['More responsible partnerships', 'Suppliers and programmes chosen for how they perform on the job.'],
                        ['Value across every hire', 'A specification that still fits when the team changes size or task.'],
                    ] as [$title, $body])
                        <li class="border-t border-[#e4e1da] pt-6">
                            <h3 class="font-bold">{{ $title }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-muted">{{ $body }}</p>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="border-y border-[#eceae4] bg-[#f7f6f3]" aria-label="Standards we specify to">
            <div class="mx-auto flex max-w-7xl flex-col gap-6 px-6 py-8 sm:flex-row sm:items-center lg:px-8">
                <x-section-header class="shrink-0">Standards we specify to</x-section-header>
                <ul class="flex flex-1 flex-wrap items-center gap-x-8 gap-y-3">
                    @foreach (['ISO 45001', 'ISO 9001', 'EN', 'ANSI', 'CE', 'NFPA'] as $standard)
                        <li class="text-sm font-extrabold tracking-[0.14em] text-ink/70">{{ $standard }}</li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="bg-primary">
            <div class="mx-auto flex max-w-7xl flex-col items-start justify-between gap-6 px-6 py-10 sm:flex-row sm:items-center lg:px-8">
                <h2 class="max-w-xl text-3xl font-semibold tracking-[-0.03em] text-balance sm:text-4xl">A safer workplace starts with a conversation.</h2>
                <a href="{{ route('contact') }}" class="inline-flex shrink-0 items-center gap-2 bg-ink px-5 py-3 text-sm font-medium text-white transition hover:bg-black">
                    Request a quotation
                    <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                </a>
            </div>
        </section>
    </main>
@endsection
