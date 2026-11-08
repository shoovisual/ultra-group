@extends('layouts.admin')

@section('title', $solution->exists ? 'Edit solution' : 'Add solution')
@section('subtitle', $solution->exists ? $solution->title : 'A new section on the homepage and the Our solutions page.')

@section('actions')
    @if ($solution->exists)
        <a href="{{ $solution->url() }}" target="_blank" class="text-sm text-[#6b6b6b] hover:text-ink">View on site</a>
    @endif
    <a href="{{ route('admin.solutions.index') }}" class="text-sm font-semibold hover:underline">All solutions</a>
@endsection

@section('content')
    @php
        $field = 'mt-1.5 w-full border border-[#e4e2dc] bg-white px-3 text-sm outline-none focus:border-ink';
        $lines = fn ($value) => implode("\n", $value ?? []);
    @endphp

    <form method="post" action="{{ $solution->exists ? route('admin.solutions.update', $solution) : route('admin.solutions.store') }}" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-[1fr_20rem]">
        @csrf
        @if ($solution->exists)
            @method('put')
        @endif

        <div class="space-y-6">
            <section class="bg-white p-6">
                <h2 class="font-bold">Section content</h2>
                <p class="mt-1 text-xs text-[#8a8a8a]">{{ $solution->exists ? 'Shown on the Our solutions page under the #'.$solution->slug.' anchor.' : 'The page address is created from the title.' }}</p>
                <div class="mt-4 grid gap-4">
                    <label class="block text-sm font-medium">Title *
                        <input name="title" required value="{{ old('title', $solution->title) }}" class="{{ $field }} h-11">
                    </label>
                    <label class="block text-sm font-medium">Eyebrow label *
                        <input name="eyebrow" required value="{{ old('eyebrow', $solution->eyebrow) }}" class="{{ $field }} h-11">
                    </label>
                    <label class="block text-sm font-medium">Heading *
                        <input name="heading" required value="{{ old('heading', $solution->heading) }}" class="{{ $field }} h-11">
                    </label>
                    <label class="block text-sm font-medium">Body
                        <textarea name="body" rows="4" class="{{ $field }} py-2.5">{{ old('body', $solution->body) }}</textarea>
                    </label>
                    <label class="block text-sm font-medium">List items <span class="font-normal text-[#8a8a8a]">(one per line; use “Label: text” for a two-column row)</span>
                        <textarea name="items" rows="7" class="{{ $field }} py-2.5">{{ old('items', $lines($solution->items)) }}</textarea>
                    </label>
                    <div class="grid gap-4 sm:grid-cols-2">
                        <label class="block text-sm font-medium">Button label
                            <input name="cta_label" value="{{ old('cta_label', $solution->cta_label) }}" class="{{ $field }} h-11">
                        </label>
                        <label class="block text-sm font-medium">Button link
                            <input name="cta_url" value="{{ old('cta_url', $solution->cta_url) }}" placeholder="contact, products or a full URL" class="{{ $field }} h-11">
                        </label>
                    </div>
                </div>
            </section>

            <section class="bg-white p-6">
                <h2 class="font-bold">Homepage card</h2>
                <p class="mt-1 text-xs text-[#8a8a8a]">The short version shown on the homepage capabilities section.</p>
                <div class="mt-4 grid gap-4">
                    <label class="block text-sm font-medium">Card text
                        <input name="card_body" value="{{ old('card_body', $solution->card_body) }}" maxlength="200" class="{{ $field }} h-11">
                    </label>
                    <label class="block text-sm font-medium">Tag lines <span class="font-normal text-[#8a8a8a]">(one per line)</span>
                        <textarea name="card_tags" rows="2" class="{{ $field }} py-2.5">{{ old('card_tags', $lines($solution->card_tags)) }}</textarea>
                    </label>
                    <label class="block text-sm font-medium">Card link label
                        <input name="card_cta" value="{{ old('card_cta', $solution->card_cta) }}" class="{{ $field }} h-11">
                    </label>
                </div>
            </section>
        </div>

        <aside class="space-y-6">
            <section class="bg-white p-6">
                <h2 class="font-bold">Photo</h2>
                @if ($solution->image)
                    <img src="{{ $solution->imageUrl() }}" alt="" class="mt-4 aspect-[4/3] w-full object-cover">
                @endif
                <label class="mt-4 block text-sm font-medium">{{ $solution->image ? 'Replace photo' : 'Add photo' }}
                    <input name="image_file" type="file" accept="image/*" class="mt-1.5 block w-full text-sm file:mr-3 file:border-0 file:bg-ink file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white">
                </label>
            </section>
            <section class="bg-white p-6">
                <label class="block text-sm font-medium">Display order
                    <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $solution->sort_order) }}" class="{{ $field }} h-11">
                </label>
                <button type="submit" class="mt-5 inline-flex w-full items-center justify-between bg-primary px-4 py-3 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">
                    {{ $solution->exists ? 'Save changes' : 'Add solution' }}
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </button>
            </section>
        </aside>
    </form>
@endsection
