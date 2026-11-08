@extends('layouts.admin')

@section('title', $product->exists ? 'Edit product' : 'Add product')
@section('subtitle', $product->exists ? $product->name : 'A new item for the public catalogue.')

@section('actions')
    @if ($product->exists)
        <a href="{{ route('admin.products.show', $product) }}" class="text-sm font-semibold hover:underline">Performance</a>
        <a href="{{ route('product', $product->slug) }}" target="_blank" class="text-sm text-[#6b6b6b] hover:text-ink">View on site</a>
    @endif
    <a href="{{ route('admin.products.index') }}" class="text-sm font-semibold hover:underline">Back to products</a>
@endsection

@section('content')
    @php
        $field = 'mt-1.5 w-full border border-[#e4e2dc] bg-white px-3 text-sm outline-none focus:border-ink';
        $lines = fn ($value) => implode("\n", $value ?? []);
    @endphp

    <form method="post" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data" class="grid gap-6 lg:grid-cols-[1fr_20rem]">
        @csrf
        @if ($product->exists) @method('put') @endif

        <div class="space-y-6">
            <section class="bg-white p-6">
                <h2 class="font-bold">Product details</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-2">
                    <label class="block text-sm font-medium sm:col-span-2">Name *
                        <input name="name" required value="{{ old('name', $product->name) }}" class="{{ $field }} h-11">
                    </label>
                    <label class="block text-sm font-medium">Category *
                        <select name="category" required class="{{ $field }} h-11">
                            @foreach ($categories as $key => $label)
                                <option value="{{ $key }}" @selected(old('category', $product->category) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-sm font-medium">Card label *
                        <input name="label" required value="{{ old('label', $product->label) }}" placeholder="e.g. Hand protection" class="{{ $field }} h-11">
                    </label>
                    <label class="block text-sm font-medium">SKU / product code
                        <input name="sku" value="{{ old('sku', $product->sku) }}" placeholder="e.g. UHH-001" class="{{ $field }} h-11">
                    </label>
                    <label class="block text-sm font-medium">Sample price (TZS, excl. VAT) *
                        <input name="price" type="number" min="0" step="1" required value="{{ old('price', $product->price) }}" class="{{ $field }} h-11">
                    </label>
                    <label class="block text-sm font-medium sm:col-span-2">Short description (card)
                        <input name="blurb" value="{{ old('blurb', $product->blurb) }}" maxlength="200" class="{{ $field }} h-11">
                    </label>
                    <label class="block text-sm font-medium sm:col-span-2">Summary (product page)
                        <textarea name="summary" rows="3" class="{{ $field }} py-2.5">{{ old('summary', $product->summary) }}</textarea>
                    </label>
                    <label class="block text-sm font-medium">Detail points <span class="font-normal text-[#8a8a8a]">(one per line)</span>
                        <textarea name="details" rows="5" class="{{ $field }} py-2.5">{{ old('details', $lines($product->details)) }}</textarea>
                    </label>
                    <label class="block text-sm font-medium">Varieties <span class="font-normal text-[#8a8a8a]">(one per line, e.g. colours or sizes)</span>
                        <textarea name="varieties" rows="5" class="{{ $field }} py-2.5">{{ old('varieties', $lines($product->varieties)) }}</textarea>
                        <span class="mt-1 block text-xs font-normal text-[#8a8a8a]">The quote form asks for a quantity per variety.</span>
                    </label>
                </div>
            </section>

            <section class="bg-white p-6">
                <h2 class="font-bold">Ratings shown on the product page</h2>
                <div class="mt-4 grid gap-4 sm:grid-cols-3">
                    <label class="block text-sm font-medium">Ratings
                        <input name="ratings" type="number" min="0" value="{{ old('ratings', $product->ratings) }}" class="{{ $field }} h-11">
                    </label>
                    <label class="block text-sm font-medium">Reviews
                        <input name="reviews" type="number" min="0" value="{{ old('reviews', $product->reviews) }}" class="{{ $field }} h-11">
                    </label>
                    <label class="block text-sm font-medium">Recommend (%)
                        <input name="recommend" type="number" min="0" max="100" value="{{ old('recommend', $product->recommend) }}" class="{{ $field }} h-11">
                    </label>
                </div>
            </section>
        </div>

        <aside class="space-y-6">
            <section class="bg-white p-6">
                <h2 class="font-bold">Photo</h2>
                <img src="{{ $product->imageUrl() }}" alt="" class="mt-4 aspect-square w-full bg-[#f4f6f8] object-contain">
                <label class="mt-4 block text-sm font-medium">Replace photo
                    <input name="image_file" type="file" accept="image/*" class="mt-1.5 block w-full text-sm file:mr-3 file:border-0 file:bg-ink file:px-3 file:py-2 file:text-xs file:font-semibold file:text-white">
                </label>
                <p class="mt-2 text-xs text-[#8a8a8a]">Square JPG or PNG on a white background works best.</p>
            </section>

            <section class="bg-white p-6">
                <label class="flex items-start gap-3 text-sm">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active)) class="mt-0.5 h-4 w-4 accent-[#FFCA08]">
                    <span><span class="block font-semibold">Visible on the website</span><span class="text-xs text-[#6b6b6b]">Hidden products stay in the admin and can be re-enabled.</span></span>
                </label>
                <button type="submit" class="mt-5 inline-flex w-full items-center justify-between bg-primary px-4 py-3 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">
                    {{ $product->exists ? 'Save changes' : 'Create product' }}
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </button>
            </section>
        </aside>
    </form>

    @if ($product->exists)
        <form method="post" action="{{ route('admin.products.destroy', $product) }}" class="mt-6" onsubmit="return confirm('Delete ' + {{ \Illuminate\Support\Js::from($product->name) }} + '? Quote requests keep the product name.')">
            @csrf
            @method('delete')
            <button type="submit" class="text-sm text-[#b42318] hover:underline">Delete this product</button>
        </form>
    @endif
@endsection
