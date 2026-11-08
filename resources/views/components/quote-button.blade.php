@props([
    'name',
    'image',
    'varieties' => [],
    'slug' => null,
])

<button
    type="button"
    data-quote-open
    data-quote-name="{{ $name }}"
    data-quote-slug="{{ $slug }}"
    data-quote-image="{{ asset('images/products/'.$image) }}"
    data-quote-varieties='@json(array_values($varieties))'
    {{ $attributes->class('flex items-center justify-between border border-ink px-4 py-3 text-left text-sm font-semibold transition hover:bg-ink hover:text-white') }}
>
    Request a quote
    <i data-lucide="arrow-up-right" class="h-4 w-4 shrink-0"></i>
</button>
