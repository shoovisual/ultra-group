@props([
    'title',
    'breadcrumb' => null,
    'eyebrow' => null,
    'eyebrowColor' => '#F5B400',
])

<section {{ $attributes->class('bg-ink text-white') }}>
    <div class="mx-auto grid max-w-7xl items-end gap-10 px-6 py-16 lg:grid-cols-[1.15fr_0.85fr] lg:px-8 lg:py-20">
        <div>
            @if (filled($breadcrumb))
                <p class="text-sm text-white/60">
                    @if (is_array($breadcrumb))
                        @foreach ($breadcrumb as $crumb)
                            @if (! $loop->first)
                                <span aria-hidden="true"> / </span>
                            @endif
                            @if (is_array($crumb) && filled($crumb['href'] ?? null))
                                <a href="{{ $crumb['href'] }}" class="hover:text-white">{{ $crumb['label'] }}</a>
                            @else
                                {{ is_array($crumb) ? $crumb['label'] : $crumb }}
                            @endif
                        @endforeach
                    @else
                        {{ $breadcrumb }}
                    @endif
                </p>
            @endif

            @if (filled($eyebrow))
                <x-section-header @class(['mt-8' => filled($breadcrumb)]) :color="$eyebrowColor">{{ $eyebrow }}</x-section-header>
            @endif

            <h1 @class([
                'max-w-2xl text-4xl font-medium text-balance sm:text-6xl sm:leading-[1.02]',
                'mt-4' => filled($eyebrow),
                'mt-6' => blank($eyebrow),
            ])>{{ $title }}</h1>
        </div>

        @if (filled(trim($slot)))
            <div class="max-w-md text-sm leading-relaxed text-white/70 lg:pb-2">
                {{ $slot }}
            </div>
        @endif
    </div>
</section>
