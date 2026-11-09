@props([
    'src',
    'alt' => '',
    'fit' => 'cover',
    'eager' => false,
])

@php
    $preview = \App\Support\BlurPreview::dataUri($src);
    $fitClass = $fit === 'contain' ? 'object-contain' : 'object-cover';
@endphp

<span {{ $attributes->class('lazy-frame') }}>
    @if ($preview)
        <img src="{{ $preview }}" alt="" aria-hidden="true" class="lazy-preview {{ $fitClass }}">
    @endif
    <img
        @if ($eager) src="{{ $src }}" fetchpriority="high" @else data-src="{{ $src }}" @endif
        alt="{{ $alt }}"
        decoding="async"
        data-lazy
        class="lazy-full {{ $fitClass }}"
    >
    @unless ($eager)
        <noscript><img src="{{ $src }}" alt="{{ $alt }}" class="lazy-full {{ $fitClass }}"></noscript>
    @endunless
</span>
