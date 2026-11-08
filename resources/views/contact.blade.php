@extends('layouts.master')

@section('title', 'Ultra Solutions — Contact us')
@section('description', 'Talk to the Ultra Solutions team in Dar es Salaam about PPE, workwear, and bespoke branding.')

@section('content')
    <main>
        <x-inner-hero
            :breadcrumb="[['label' => 'Home', 'href' => route('home')], ['label' => 'Contact us']]"
            eyebrow="Contact us"
            title="Tell us what your team needs."
        >
            Product enquiries, bulk PPE supply or bespoke uniforms and branding — start a conversation with Ultra Solutions. Share your requirements and request a quotation.
        </x-inner-hero>

        <section class="mx-auto grid max-w-7xl items-start gap-10 px-6 py-16 lg:grid-cols-[minmax(0,22rem)_minmax(0,1fr)] lg:gap-14 lg:px-8 lg:py-20">
            <div>
                <x-section-header>Let's talk</x-section-header>
                <h2 class="mt-5 text-[2.15rem] font-semibold leading-[1.05] tracking-[-0.04em] sm:text-4xl">Practical advice. A direct conversation.</h2>
                <p class="mt-5 max-w-sm text-sm leading-relaxed text-[#6a6862]">Tell us about your organization, your people and the work they do. Our sales team is your starting point.</p>

                <div class="mt-8 space-y-6 text-sm">
                    <div class="flex gap-3">
                        <i data-lucide="phone" class="mt-0.5 h-4 w-4 shrink-0 text-ink"></i>
                        <div>
                            <p class="text-[11px] font-semibold tracking-[0.16em] text-[#8d8b86] uppercase">Call our team</p>
                            <a href="{{ $phoneHref }}" class="mt-1 block text-lg font-bold tracking-[-0.02em] hover:text-[#5e5c57]">{{ $phone }}</a>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <i data-lucide="mail" class="mt-0.5 h-4 w-4 shrink-0 text-ink"></i>
                        <div>
                            <p class="text-[11px] font-semibold tracking-[0.16em] text-[#8d8b86] uppercase">Email sales</p>
                            <a href="mailto:{{ $email }}" class="mt-1 block font-bold hover:text-[#5e5c57]">{{ $email }}</a>
                        </div>
                    </div>
                </div>

                <article class="mt-8 bg-[#f3f2ee] p-6">
                    <div class="flex gap-3">
                        <i data-lucide="map-pin" class="mt-0.5 h-4 w-4 shrink-0 text-ink"></i>
                        <div class="min-w-0">
                            <p class="text-[11px] font-semibold tracking-[0.16em] text-[#8d8b86] uppercase">Find us in {{ $city }}</p>
                            <h3 class="mt-3 max-w-[12rem] text-xl font-bold leading-tight tracking-[-0.03em]">{{ $address }}</h3>
                            <p class="mt-3 text-sm leading-relaxed text-[#6a6862]">{{ $postalLine }}<br>{{ $country }}</p>
                            @if ($websiteHref)
                                <a href="{{ $websiteHref }}" class="mt-5 block border-t border-[#e4e1da] pt-4 text-sm font-medium text-ink hover:text-[#5e5c57]">{{ $websiteLabel }}</a>
                            @endif
                        </div>
                    </div>
                </article>
            </div>

            <form method="post" action="{{ route('quote-requests.store') }}" class="rounded-lg bg-[#f6f5f1] p-6 sm:p-8">
                @csrf
                <input type="hidden" name="source" value="contact">
                <input type="hidden" name="redirect" value="{{ route('contact') }}">
                <div @if (session('quote_sent')) hidden @endif>
                    <div class="flex items-baseline justify-between gap-4">
                        <h2 class="text-2xl font-extrabold tracking-[-0.03em]">Send an enquiry</h2>
                        <p class="text-xs text-[#8a8680]">* Required fields</p>
                    </div>
                    @if ($errors->any())
                        <ul class="mt-4 space-y-1 rounded-md border-l-2 border-[#e23d2b] bg-white px-4 py-3 text-sm text-[#b42318]">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <label class="block text-sm font-medium">Full name *
                            <input name="name" value="{{ old('name') }}" required autocomplete="name" placeholder="Your name" class="mt-1.5 h-11 w-full rounded-md border border-[#e4e2dc] bg-white px-3 text-sm outline-none placeholder:text-[#9a9792] focus:border-ink">
                        </label>
                        <label class="block text-sm font-medium">Company / organization
                            <input name="company" value="{{ old('company') }}" autocomplete="organization" placeholder="Organization name" class="mt-1.5 h-11 w-full rounded-md border border-[#e4e2dc] bg-white px-3 text-sm outline-none placeholder:text-[#9a9792] focus:border-ink">
                        </label>
                        <label class="block text-sm font-medium">Email address *
                            <input name="email" value="{{ old('email') }}" type="email" required autocomplete="email" placeholder="you@company.com" class="mt-1.5 h-11 w-full rounded-md border border-[#e4e2dc] bg-white px-3 text-sm outline-none placeholder:text-[#9a9792] focus:border-ink">
                        </label>
                        <label class="block text-sm font-medium">Phone number
                            <input name="phone" value="{{ old('phone') }}" type="tel" autocomplete="tel" placeholder="+255" class="mt-1.5 h-11 w-full rounded-md border border-[#e4e2dc] bg-white px-3 text-sm outline-none placeholder:text-[#9a9792] focus:border-ink">
                        </label>
                    </div>

                    <fieldset class="mt-5">
                        <legend class="text-sm font-medium">What can we help you with? *</legend>
                        <div class="mt-2 grid gap-2 sm:grid-cols-3">
                            @foreach (['ppe' => 'PPE / product enquiry', 'bulk' => 'Bulk PPE supply', 'uniforms' => 'Uniforms & branding'] as $value => $label)
                                <label class="flex cursor-pointer items-center gap-2 rounded-md border border-[#e4e2dc] bg-white px-3 py-3 text-sm has-checked:border-[#F3E3A1] has-checked:bg-[#FFF6D8]">
                                    <input type="checkbox" name="help[]" value="{{ $value }}" class="accent-primary" @checked(in_array($value, old('help', ['ppe']), true))>
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                    </fieldset>

                    <label class="mt-4 block text-sm font-medium">Product or service of interest
                        <input name="interest" value="{{ $interest }}" placeholder="e.g. Ultra HD Safety Boots, workwear or custom uniforms" class="mt-1.5 h-11 w-full rounded-md border border-[#e4e2dc] bg-white px-3 text-sm outline-none placeholder:text-[#9a9792] focus:border-ink">
                    </label>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <label class="block text-sm font-medium">Approximate quantity
                            <input name="quantity" value="{{ old('quantity') }}" placeholder="Quantity and unit, e.g. 50 pairs" class="mt-1.5 h-11 w-full rounded-md border border-[#e4e2dc] bg-white px-3 text-sm outline-none placeholder:text-[#9a9792] focus:border-ink">
                        </label>
                        <label class="block text-sm font-medium">Delivery location
                            <input name="location" value="{{ old('location') }}" placeholder="City / region" class="mt-1.5 h-11 w-full rounded-md border border-[#e4e2dc] bg-white px-3 text-sm outline-none placeholder:text-[#9a9792] focus:border-ink">
                        </label>
                    </div>
                    <label class="mt-4 block text-sm font-medium">Your message / requirements *
                        <textarea name="message" rows="5" required placeholder="Tell us about the task, hazards, sizes, product models and any branding needs." class="mt-1.5 w-full rounded-md border border-[#e4e2dc] bg-white px-3 py-2.5 text-sm outline-none placeholder:text-[#9a9792] focus:border-ink">{{ old('message') }}</textarea>
                    </label>
                    <div class="mt-5 flex flex-wrap items-center gap-4">
                        <button type="submit" class="inline-flex items-center gap-3 rounded-sm bg-primary px-5 py-3 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">
                            Submit enquiry
                            <i data-lucide="arrow-right" class="h-4 w-4"></i>
                        </button>
                        <p class="max-w-xs text-xs leading-relaxed text-[#8a8680]">Your requirements are the starting point for our conversation.</p>
                    </div>
                </div>
                @if (session('quote_sent'))
                    <div class="py-16">
                        <h2 class="text-2xl font-extrabold tracking-[-0.03em]">Thank you. We have your enquiry.</h2>
                        <p class="mt-3 max-w-sm text-sm leading-relaxed text-[#5e5c57]">Your reference is <strong>{{ session('quote_sent') }}</strong>. The sales team will come back with a practical next step.</p>
                    </div>
                @endif
            </form>
        </section>

        <section class="border-t border-[#eceae4]">
            <div class="mx-auto grid max-w-7xl gap-10 px-6 py-14 md:grid-cols-2 lg:px-8">
                <article class="flex gap-4 border-[#eceae4] md:border-r md:pr-10">
                    <i data-lucide="clipboard-list" class="mt-1 h-5 w-5 shrink-0"></i>
                    <div>
                        <h2 class="text-lg font-bold">For procurement teams</h2>
                        <p class="mt-2 text-sm leading-relaxed text-[#5e5c57]">Include product names, quantities, sizes and workplace hazards. A list of requirements helps us prepare a relevant quotation.</p>
                    </div>
                </article>
                <article class="flex gap-4">
                    <i data-lucide="scissors" class="mt-1 h-5 w-5 shrink-0"></i>
                    <div>
                        <h2 class="text-lg font-bold">For uniforms &amp; custom branding</h2>
                        <p class="mt-2 text-sm leading-relaxed text-[#5e5c57]">Share garment types, measurements, logo artwork and preferred branding: in-house embroidery, screen printing or heat transfer.</p>
                    </div>
                </article>
            </div>
        </section>
    </main>
@endsection
