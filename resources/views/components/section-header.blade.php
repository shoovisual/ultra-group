@props([
    'color' => null,
])

<p
    {{ $attributes->class([
        'inline-flex items-center gap-3.5 text-[13px] font-semibold tracking-[0.16em] uppercase',
        'text-[#8a8a8a]' => $color === null,
    ]) }}
    @if (filled($color)) style="color: {{ e($color) }}" @endif
>
    <span class="block h-0.5 w-5 shrink-0 bg-primary" aria-hidden="true"></span>
    <span>{{ $slot }}</span>
</p>
