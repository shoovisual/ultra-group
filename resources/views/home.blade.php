@extends('layouts.master')
@section('content')
    @php
        use App\Models\Setting;

        $phone = Setting::get('phone');
        $ppePhone = Setting::get('ppe_phone');
        $email = Setting::get('email');

        $capabilities = $solutions->map(fn ($solution) => [
            'number' => $solution->number,
            'image' => $solution->imageUrl(),
            'alt' => $solution->title,
            'title' => $solution->title,
            'body' => $solution->card_body,
            'tags' => $solution->card_tags ?? [],
            'cta' => $solution->card_cta ?: 'Find out more',
            'href' => $solution->url(),
        ])->all();

        $products = [
            ['icon' => 'hard-hat', 'title' => 'Head protection'],
            ['icon' => 'glasses', 'title' => 'Eye & face protection'],
            ['icon' => 'ear', 'title' => 'Hearing protection'],
            ['icon' => 'wind', 'title' => 'Respiratory protection'],
            ['icon' => 'hand', 'title' => 'Hand protection'],
            ['icon' => 'shirt', 'title' => 'Protective clothing'],
            ['icon' => 'footprints', 'title' => 'Safety footwear'],
            ['icon' => 'person-standing', 'title' => 'High-visibility workwear'],
            ['icon' => 'briefcase', 'title' => 'General workwear'],
        ];

        $industries = [
            ['image' => 'sector-construction.jpg', 'alt' => 'Construction crew reviewing drawings on site', 'title' => 'Construction & Engineering', 'body' => 'PPE and workwear for demanding sites.'],
            ['image' => 'sector-mining.jpg', 'alt' => 'Supervisor with a clipboard in an open-pit mine', 'title' => 'Mining & Extractives', 'body' => 'Protection for high-risk working environments.'],
            ['image' => 'sector-manufacturing.jpg', 'alt' => 'Operator at a factory machine control panel', 'title' => 'Manufacturing & Industrial', 'body' => 'Workplace protection and industrial workwear.'],
            ['image' => 'sector-energy.jpg', 'alt' => 'Technician working on outdoor industrial piping', 'title' => 'Oil, Gas & Energy', 'body' => 'Equipment for complex operational settings.'],
            ['image' => 'sector-healthcare.jpg', 'alt' => 'Healthcare worker checking stock in a pharmacy', 'title' => 'Healthcare', 'body' => 'Uniforms and appropriate protective solutions.'],
            ['image' => 'sector-logistics.jpg', 'alt' => 'Driver loading boxes into a delivery truck', 'title' => 'Transport & Logistics', 'body' => 'Workwear and PPE for field and logistics teams.'],
        ];

        $steps = [
            ['n' => '01', 'title' => 'Understand', 'body' => 'We learn about your workplace, people, operations and safety requirements.'],
            ['n' => '02', 'title' => 'Assess', 'body' => 'We consider the environment, hazards and the practical needs of your operation.'],
            ['n' => '03', 'title' => 'Recommend', 'body' => 'We identify practical, fit-for-purpose products and solutions for your team.'],
            ['n' => '04', 'title' => 'Deliver', 'body' => 'We coordinate supply and delivery with a focus on reliability and efficiency.'],
            ['n' => '05', 'title' => 'Support', 'body' => 'We remain available as your requirements evolve and new needs emerge.'],
            ['n' => '06', 'title' => 'Improve', 'body' => 'We look for ways to improve safety, efficiency and long-term value.'],
        ];

        $standards = ['ISO 45001', 'ISO 9001', 'EN', 'ANSI', 'CE', 'NFPA'];
    @endphp

    <main>
        <section class="bg-black text-white">
            <div class="grid lg:min-h-160 lg:grid-cols-2">
                <div class="hero-copy flex flex-col justify-center">
                    <x-section-header color="#fff">Workplace safety</x-section-header>
                    <h1 class="mt-5 max-w-xl text-4xl font-medium sm:text-5xl lg:text-[4.0rem] lg:leading-[1.05]">
                        Creating Safer Workplaces
                    </h1>
                    <p class="mt-6 max-w-md text-base leading-relaxed text-white/70">
                        Protective equipment, workwear, and training for teams that cannot afford a gap between the standard and the job.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-5">
                        <a href="#contact" class="inline-flex items-center bg-primary px-5 py-3 gap-2 text-sm font-semibold text-ink transition hover:bg-primary">Request a quote <i data-lucide="arrow-up-right" class="h-4 w-4"></i></a>
                        <a href="#approach" class="inline-flex items-center gap-2 text-sm font-semibold text-white/85 hover:text-white">
                            Explore our approach
                            <i data-lucide="arrow-down" class="h-4 text-primary w-4"></i>
                        </a>
                    </div>
                </div>
                <div class="flex flex-col">
                    <x-lazy-image :src="asset('images/home/hero.jpg')" alt="Two colleagues in yellow hard hats reviewing a tablet in a warehouse" eager class="h-72 w-full sm:h-112 lg:h-auto lg:min-h-130 lg:flex-1" />
                    <p class="px-6 py-4 text-sm text-white/65 border-primary lg:px-8"><span class="border-l-2 pl-2 border-primary">Reviewed on site, with the people who wear it.</span></p>
                </div>
            </div>
        </section>

        <section class="border-b border-[#eceae4] bg-off-white" aria-label="How we work with clients">
            <ul class="mx-auto grid max-w-7xl gap-8 px-6 py-8 sm:grid-cols-2 lg:grid-cols-4 lg:px-8">
                @foreach ([
                    ['shield-check', 'Certified specification', 'Products chosen against recognised standards.'],
                    ['building-2', 'Sector experience', 'Programmes shaped around how your teams work.'],
                    ['handshake', 'One accountable partner', 'Supply, branding, and training in one place.'],
                    ['map-pin', 'Support that stays', 'Local follow-through after the order ships.'],
                ] as [$icon, $title, $body])
                    <li class="flex gap-5 items-center">
                        <span class="mt-0.5 grid shrink-0 place-items-center text-ink">
                            <i data-lucide="{{ $icon }}" class="h-7 w-7"></i>
                        </span>
                        <span>
                            <span class="block text-md font-medium">{{ $title }}</span>
                            <span class="mt-1 block text-xs leading-tight text-muted">{{ $body }}</span>
                        </span>
                    </li>
                @endforeach
            </ul>
        </section>

        <section id="approach" class="mx-auto max-w-7xl px-6 py-20 lg:px-8 lg:py-24">
            <div class="grid items-start gap-10 lg:grid-cols-2 lg:gap-20">
                <div>
                    <x-section-header>A partner in safer work</x-section-header>
                    <h2 class="mt-5 text-4xl font-semibold text-balance sm:text-5xl sm:leading-[1.05]">Safety is more than compliance. It's about people.</h2>
                </div>
                <div class="max-w-xl lg:pt-12">
                    <p class="text-sm leading-relaxed text-[#5c5c5c] sm:text-base">Ultra Solutions Limited is a Tanzanian-owned business providing health, safety and workforce solutions to organizations across Tanzania.</p>
                    <p class="mt-5 text-sm leading-relaxed text-[#5c5c5c] sm:text-base">We were founded on a simple belief: every person deserves a safe working environment. We bring together quality products, practical expertise and responsive service to help you protect people and build long-term value.</p>
                    <a href="{{ route('about') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-ink hover:text-black">
                        Get to know Ultra Solutions
                        <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                    </a>
                </div>
            </div>
            <dl class="mt-16 grid gap-10 border-t border-[#eceae4] pt-10 sm:grid-cols-3">
                @foreach ([
                    ['15+', 'Years beside safety and procurement teams.'],
                    ['1,000+', 'Products specified for real work, not a photograph.'],
                    ['500+', 'Organisations supported across the region.'],
                ] as [$value, $label])
                    <div>
                        <dt class="text-4xl font-semibold tracking-[-0.04em]">{{ $value }}</dt>
                        <dd class="mt-3 max-w-xs text-sm leading-relaxed text-muted">{{ $label }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section id="capabilities" class="bg-off-white py-20 lg:py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid items-end gap-8 lg:grid-cols-[1.15fr_0.85fr]">
                    <div>
                        <x-section-header>What we do</x-section-header>
                        <h2 class="mt-5 max-w-xl text-4xl font-semibold tracking-[-0.04em] text-balance sm:text-5xl sm:leading-[1.02]">{{ $solutions->count() === 3 ? 'Three capabilities. One dependable partner.' : 'Our capabilities. One dependable partner.' }}</h2>
                    </div>
                    <p class="max-w-sm text-sm leading-relaxed text-[#6b6b6b] lg:justify-self-end lg:pb-2 lg:text-right">From everyday protection to a complete workforce uniform programme, find the right starting point for your organization.</p>
                </div>
                <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($capabilities as $card)
                        <article class="flex flex-col bg-white">
                            <x-lazy-image :src="$card['image']" :alt="$card['alt']" class="aspect-4/3 w-full" />
                            <div class="flex flex-1 flex-col p-6">
                                <div class="flex items-start gap-4">
                                    <span class="text-xl font-medium text-[#9a9a9a]">{{ $card['number'] }}</span>
                                    <h3 class="text-2xl font-medium leading-tight">{{ $card['title'] }}</h3>
                                </div>
                                <p class="mt-4 text-sm leading-relaxed text-[#5c5c5c]">{{ $card['body'] }}</p>
                                <div class="mt-5 border-t border-[#eceae4] pt-4 text-xs leading-relaxed text-[#8a8a8a]">
                                    @foreach ($card['tags'] as $line)
                                        <span class="block">{{ $line }}</span>
                                    @endforeach
                                </div>
                                <a href="{{ $card['href'] }}" class="mt-auto flex items-center justify-between pt-6 text-sm font-semibold text-ink">
                                    {{ $card['cta'] }}
                                    <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="products" class="mx-auto max-w-7xl px-6 py-20 lg:px-8 lg:py-24">
            <div class="grid items-start gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16">
                <div>
                    <x-section-header>Personal protective equipment</x-section-header>
                    <h2 class="mt-5 max-w-sm text-4xl font-semibold tracking-[-0.04em] text-balance sm:text-5xl sm:leading-[1.05]">The right protection starts with the risk.</h2>
                    <p class="mt-5 max-w-sm text-sm leading-relaxed text-[#6b6b6b]">A construction worker, healthcare professional and factory operator face different conditions. We help you select PPE around your people, environment and operational needs.</p>
                    <a href="{{ route('contact') }}" class="mt-8 inline-flex items-center gap-2 bg-ink px-5 py-3 text-sm font-semibold text-white transition hover:bg-black">
                        Discuss your PPE needs
                        <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                    </a>
                    @if ($ppePhone)
                        <p class="mt-5 text-xs text-[#8a8a8a]">PPE enquiries: <a href="{{ Setting::telHref($ppePhone) }}" class="hover:text-ink">{{ $ppePhone }}</a></p>
                    @endif
                </div>
                <div>
                    <ul class="grid border border-line sm:grid-cols-3">
                        @foreach ($products as $product)
                            <li @class([
                                'border-line p-6 sm:p-7',
                                'border-b last:border-b-0',
                                'sm:border-r' => $loop->iteration % 3 !== 0,
                                'sm:border-b-0' => $loop->iteration > 6,
                            ])>
                                <i data-lucide="{{ $product['icon'] }}" class="h-6 w-6 text-[#e39a12]"></i>
                                <h3 class="mt-4 text-sm font-medium text-ink">{{ $product['title'] }}</h3>
                            </li>
                        @endforeach
                    </ul>
                    <p class="mt-4 flex items-center justify-end gap-2 text-xs text-[#6b6b6b]">
                        <span class="h-1.5 w-1.5 shrink-0 bg-[#e39a12]" aria-hidden="true"></span>
                        Tell us the task. We'll help identify fit-for-purpose options.
                    </p>
                </div>
            </div>
        </section>

        <section id="workwear" class="grid bg-ink text-white lg:grid-cols-2">
            <div class="relative min-h-112 lg:min-h-160">
                <x-lazy-image :src="asset('images/home/workwear-tailor.jpg')" alt="A tailor cutting navy fabric on a wooden table in a sewing workshop" class="absolute inset-0 h-full w-full" />
                <div class="absolute right-5 bottom-5 z-10 w-52 bg-primary p-5 text-ink sm:right-8 sm:bottom-8">
                    <i data-lucide="scissors" class="h-5 w-5"></i>
                    <p class="mt-4 text-lg font-bold leading-tight">Your people. Your fit. Your identity.</p>
                    <p class="mt-3 text-xs leading-relaxed">Custom workwear, shaped around your organization.</p>
                </div>
            </div>
            <div class="workwear-copy flex flex-col justify-center">
                <x-section-header color="#fff">Made for your team</x-section-header>
                <h2 class="mt-5 max-w-lg text-4xl font-semibold tracking-[-0.04em] text-balance sm:text-5xl sm:leading-[1.05]">Workwear that works. A brand that belongs.</h2>
                <p class="mt-5 max-w-lg text-sm leading-relaxed text-white/70">From the first design to a bulk uniform order, our tailoring and customization services bring consistency, practicality and a professional identity to your workforce.</p>
                <dl class="mt-8 max-w-xl border-b border-white/15 text-sm">
                    @foreach ([
                        ['Design & fit', 'Custom garment design, size customization and uniform production.'],
                        ['Brand application', 'Embroidery, screen/garment printing and logo application.'],
                        ['Team-wide consistency', 'Corporate branding, customized workwear and bulk production.'],
                    ] as [$label, $body])
                        <div class="grid gap-2 border-t border-white/15 py-4 sm:grid-cols-[11rem_1fr] sm:items-center sm:gap-8">
                            <dt class="font-semibold">{{ $label }}</dt>
                            <dd class="text-white/65">{{ $body }}</dd>
                        </div>
                    @endforeach
                </dl>
                <a href="{{ route('contact') }}" class="mt-8 inline-flex w-fit items-center gap-2 bg-primary px-5 py-3 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">
                    Plan your custom uniforms
                    <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                </a>
            </div>
        </section>

        <section id="industries" class="mx-auto max-w-7xl px-6 py-20 lg:px-8 lg:py-24">
            <div class="grid items-end gap-8 lg:grid-cols-[1.15fr_0.85fr]">
                <div>
                    <x-section-header>Built around your environment</x-section-header>
                    <h2 class="mt-5 max-w-xl text-4xl font-semibold tracking-[-0.04em] text-balance sm:text-5xl sm:leading-[1.05]">Different industries. A shared priority: people.</h2>
                </div>
                <p class="max-w-sm text-sm leading-relaxed text-[#6b6b6b] lg:justify-self-end lg:pb-1 lg:text-right">Every workplace has its own demands. Our solutions are shaped to support the realities of your sector.</p>
            </div>
            <div class="mt-12 grid gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($industries as $industry)
                    <article>
                        <x-lazy-image :src="asset('images/home/'.$industry['image'])" :alt="$industry['alt']" class="aspect-16/10 w-full rounded-md" />
                        <div class="mt-4 flex items-start justify-between gap-3">
                            <h3 class="text-base font-bold tracking-[-0.01em]">{{ $industry['title'] }}</h3>
                            <i data-lucide="arrow-up-right" class="mt-0.5 h-4 w-4 shrink-0 text-primary" aria-hidden="true"></i>
                        </div>
                        <p class="mt-1 text-sm leading-relaxed text-[#6b6b6b]">{{ $industry['body'] }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="partnership" class="bg-off-white py-20 lg:py-24">
            <div class="mx-auto max-w-7xl px-6 lg:px-8">
                <div class="grid items-end gap-8 lg:grid-cols-[1.15fr_0.85fr]">
                    <div>
                        <x-section-header>How we work</x-section-header>
                        <h2 class="mt-5 max-w-xl text-4xl font-semibold tracking-[-0.04em] text-balance sm:text-5xl sm:leading-[1.05]">From Product Supply to Solution Partnership.</h2>
                    </div>
                    <p class="max-w-md text-sm leading-relaxed text-[#6b6b6b] lg:justify-self-end lg:pb-1 lg:text-right">A considered process that puts your operational needs first and keeps the relationship moving beyond the point of sale.</p>
                </div>
                <ol class="mt-14 grid gap-x-8 gap-y-12 md:grid-cols-3">
                    @foreach ($steps as $step)
                        <li>
                            <div class="flex items-center gap-3">
                                <span class="text-xl font-bold tracking-[-0.03em]">{{ $step['n'] }}</span>
                                <span class="h-px flex-1 bg-[#e3e1db]"></span>
                                <span class="h-1.5 w-1.5 shrink-0 bg-primary" aria-hidden="true"></span>
                            </div>
                            <h3 class="mt-5 text-base font-bold">{{ $step['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-[#6b6b6b]">{{ $step['body'] }}</p>
                        </li>
                    @endforeach
                </ol>
                <p class="mt-12 flex flex-wrap items-baseline gap-x-3 border-t border-[#e3e1db] pt-5 text-sm">
                    <span class="text-xs font-bold tracking-[0.14em] uppercase">Customer partnership</span>
                    <span class="text-[#6b6b6b]">We listen, understand and collaborate  rather than simply sell products.</span>
                </p>
            </div>
        </section>

        <section id="capability" class="mx-auto max-w-7xl px-6 py-20 lg:px-8 lg:py-24">
            <div class="grid items-start gap-12 lg:grid-cols-2 lg:gap-16">
                <div>
                    <x-section-header>Rooted in Tanzania. Looking ahead.</x-section-header>
                    <h2 class="mt-5 max-w-lg text-4xl font-semibold tracking-[-0.04em] text-balance sm:text-5xl sm:leading-[1.05]">Building capability. Creating lasting value.</h2>
                    <p class="mt-5 max-w-xl text-sm leading-relaxed text-[#6b6b6b]">Our ambitions go beyond supply. We are working toward a future of more accessible safety solutions, stronger local skills and more responsible use of resources.</p>
                    <ul class="mt-8">
                        @foreach ([
                            ['Strengthening local capacity', 'Developing tailoring and manufacturing skills, employment and productive capacity in Tanzania.'],
                            ['Making resources go further', 'Prioritizing durable products, responsible sourcing, resource efficiency and reduced waste.'],
                            ['Growing with purpose', 'Expanding access, exploring innovation and building strategic partnerships  with a long-term ambition to serve wider African markets.'],
                        ] as [$title, $body])
                            <li class="border-t border-line py-5">
                                <h3 class="text-sm font-bold">{{ $title }}</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-[#6b6b6b]">{{ $body }}</p>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <figure>
                    <x-lazy-image :src="asset('images/home/capability-folding.jpg')" alt="Hands folding navy fabric on a wooden tailoring table" class="aspect-4/3 w-full rounded-md" />
                    <figcaption class="mt-4 flex items-start gap-3 text-sm leading-relaxed text-[#6b6b6b]">
                        <span class="mt-0.5 h-5 w-0.5 shrink-0 bg-primary" aria-hidden="true"></span>
                        Investing in the potential of local tailoring, customization and workwear capabilities.
                    </figcaption>
                </figure>
            </div>
            <div class="mt-14 border-t border-line pt-6">
                <p class="text-[11px] font-semibold tracking-[0.16em] text-[#8a8a8a] uppercase">The values behind every decision</p>
                <ul class="mt-4 flex flex-wrap gap-x-6 gap-y-3 lg:justify-between">
                    @foreach (['Safety First', 'Reliability', 'Quality', 'Responsibility', 'Continuous Improvement', 'Customer Partnership'] as $value)
                        <li class="flex items-center gap-2 text-sm font-semibold">
                            <span class="h-1.5 w-1.5 shrink-0 bg-primary" aria-hidden="true"></span>
                            {{ $value }}
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section class="border-y border-[#eceae4] bg-[#f7f6f3]" aria-label="Standards we specify to">
            <div class="mx-auto flex max-w-7xl flex-col gap-6 px-6 py-8 sm:flex-row sm:items-center lg:px-8">
                <x-section-header class="shrink-0">Standards we specify to</x-section-header>
                <ul class="flex flex-1 flex-wrap items-center gap-x-8 gap-y-3">
                    @foreach ($standards as $standard)
                        <li class="text-sm font-extrabold tracking-[0.14em] text-ink/70">{{ $standard }}</li>
                    @endforeach
                </ul>
            </div>
        </section>

        <section id="contact" class="mx-auto grid max-w-7xl items-start gap-12 px-6 py-20 lg:grid-cols-[0.8fr_1.2fr] lg:gap-16 lg:px-8 lg:py-24">
            <div>
                <x-section-header>Let's equip your workforce</x-section-header>
                <h2 class="mt-5 max-w-sm text-4xl font-semibold tracking-[-0.04em] text-balance sm:text-5xl sm:leading-[1.05]">Tell us what your team needs.</h2>
                <p class="mt-5 max-w-md text-sm leading-relaxed text-[#6b6b6b]">Whether you need PPE, a workwear programme or custom-branded uniforms, start a conversation with our team. Share your requirements and request a quotation.</p>
                <ul class="mt-8 space-y-5 text-sm">
                    <li class="flex items-start gap-3">
                        <i data-lucide="phone" class="mt-0.5 h-4 w-4 shrink-0"></i>
                        <span>
                            <span class="block text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">Call our team</span>
                            <a href="{{ Setting::telHref($phone) }}" class="mt-1 block font-bold hover:underline">{{ $phone }}</a>
                        </span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="mail" class="mt-0.5 h-4 w-4 shrink-0"></i>
                        <span>
                            <span class="block text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">Email sales</span>
                            <a href="mailto:{{ $email }}" class="mt-1 block font-bold hover:underline">{{ $email }}</a>
                        </span>
                    </li>
                    <li class="flex items-start gap-3">
                        <i data-lucide="map-pin" class="mt-0.5 h-4 w-4 shrink-0"></i>
                        <span>
                            <span class="block text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">{{ trim(Setting::get('city').', '.Setting::get('country'), ', ') }}</span>
                            <span class="mt-1 block font-bold">Ultra Solutions Ltd</span>
                            @if (Setting::get('address'))
                                <span class="block text-[#3d3d3d]">{{ Setting::get('address') }}</span>
                            @endif
                            <span class="block text-[#3d3d3d]">{{ implode(', ', array_filter([Setting::get('po_box'), Setting::get('city'), Setting::get('country')])) }}</span>
                        </span>
                    </li>
                </ul>
                <p class="mt-8 flex max-w-sm items-start gap-3 bg-[#f7f0c8] px-4 py-4 text-sm leading-relaxed">
                    <i data-lucide="clipboard" class="mt-0.5 h-4 w-4 shrink-0"></i>
                    <span>Have a procurement brief? Include quantities, sizes, branding needs and your delivery location.</span>
                </p>
            </div>

            <form method="post" action="{{ route('quote-requests.store') }}" class="bg-[#f6f5f2] p-6 sm:p-8">
                @csrf
                <input type="hidden" name="source" value="website">
                <input type="hidden" name="redirect" value="{{ route('home') }}#contact">
                <div @if (session('quote_sent')) hidden @endif>
                    <div class="flex items-baseline justify-between gap-4">
                        <h3 class="text-xl font-bold">Request a quotation</h3>
                        <p class="text-xs text-[#8a8a8a]">* Required fields</p>
                    </div>
                    @if ($errors->any())
                        <ul class="mt-4 space-y-1 border-l-2 border-[#e23d2b] bg-white px-4 py-3 text-sm text-[#b42318]">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @php
                        $field = 'mt-1.5 w-full border border-[#e4e2dc] bg-white px-3 text-sm outline-none placeholder:text-[#a3a097] focus:border-ink';
                    @endphp
                    <div class="mt-6 grid gap-x-4 gap-y-5 sm:grid-cols-2">
                        <label class="block text-xs font-medium">Full name *
                            <input name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Your name" class="{{ $field }} h-11">
                        </label>
                        <label class="block text-xs font-medium">Organization *
                            <input name="organization" value="{{ old('organization') }}" required autocomplete="organization" placeholder="Company or organization" class="{{ $field }} h-11">
                        </label>
                        <label class="block text-xs font-medium">Work email *
                            <input name="email" value="{{ old('email') }}" type="email" required autocomplete="email" placeholder="you@company.com" class="{{ $field }} h-11">
                        </label>
                        <label class="block text-xs font-medium">Phone number *
                            <input name="phone" value="{{ old('phone') }}" type="tel" required autocomplete="tel" placeholder="+255" class="{{ $field }} h-11">
                        </label>
                        <fieldset class="sm:col-span-2">
                            <legend class="text-xs font-medium">What can we help you with? *</legend>
                            <div class="mt-1.5 grid gap-2 sm:grid-cols-3">
                                @foreach (['ppe' => 'PPE', 'workwear' => 'Workwear', 'uniforms' => 'Custom uniforms'] as $value => $label)
                                    <label class="flex cursor-pointer items-center gap-2.5 border border-[#e4e2dc] bg-white px-3 py-2.5 text-sm has-checked:border-ink">
                                        <input type="checkbox" name="help[]" value="{{ $value }}" class="peer sr-only" @checked($value === 'ppe')>
                                        <span class="grid h-3.5 w-3.5 shrink-0 place-items-center border border-[#c8c4bc] bg-white text-transparent peer-checked:border-primary peer-checked:bg-primary peer-checked:text-ink">
                                            <i data-lucide="check" class="h-2.5 w-2.5"></i>
                                        </span>
                                        {{ $label }}
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>
                        <label class="block text-xs font-medium">Approximate quantity (optional)
                            <input name="quantity" value="{{ old('quantity') }}" placeholder="e.g. 100 units" class="{{ $field }} h-11">
                        </label>
                        <label class="block text-xs font-medium">Delivery location (optional)
                            <input name="location" value="{{ old('location') }}" placeholder="Town / region" class="{{ $field }} h-11">
                        </label>
                        <label class="block text-xs font-medium sm:col-span-2">Your requirements *
                            <textarea name="requirements" rows="5" required placeholder="Tell us about the products, workplace hazards, sizes, branding and timing you have in mind." class="{{ $field }} py-2.5">{{ old('requirements') }}</textarea>
                        </label>
                    </div>
                    <label class="mt-5 flex items-start gap-2.5 text-sm text-[#3d3d3d]">
                        <input type="checkbox" name="consent" required class="mt-0.5 h-4 w-4 shrink-0 accent-primary">
                        I agree to be contacted by Ultra Solutions about this enquiry.
                    </label>
                    <div class="mt-6 flex flex-wrap items-center justify-between gap-4">
                        <button type="submit" class="inline-flex items-center gap-2 bg-primary px-5 py-3 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">
                            Send quotation request
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </button>
                        <p class="max-w-[16rem] text-xs leading-relaxed text-[#8a8a8a] sm:text-right">Your requirements are the starting point for our conversation.</p>
                    </div>
                </div>
                @if (session('quote_sent'))
                    <div class="py-10">
                        <p class="text-lg font-bold">Thank you. We have your quotation request.</p>
                        <p class="mt-2 max-w-sm text-sm leading-relaxed text-muted">Your reference is <strong>{{ session('quote_sent') }}</strong>. A member of the team will come back within one working day.</p>
                    </div>
                @endif
            </form>
        </section>
    </main>
@endsection
