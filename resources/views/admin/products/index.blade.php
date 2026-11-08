@extends('layouts.admin')

@section('title', 'Products')
@section('subtitle', $products->total().' in the catalogue.')

@section('actions')
    <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 bg-primary px-4 py-2.5 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">
        <i data-lucide="plus" class="h-4 w-4"></i>
        Add product
    </a>
@endsection

@section('content')
    <form method="get" class="flex flex-wrap items-center gap-3">
        <input name="q" value="{{ request('q') }}" placeholder="Search by name" class="h-10 w-64 border border-[#e4e2dc] bg-white px-3 text-sm outline-none focus:border-ink">
        <select name="category" class="h-10 border border-[#e4e2dc] bg-white px-3 text-sm outline-none focus:border-ink">
            <option value="">All categories</option>
            @foreach ($categories as $key => $label)
                <option value="{{ $key }}" @selected(request('category') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        <button type="submit" class="h-10 bg-ink px-4 text-sm font-semibold text-white">Filter</button>
        @if (request()->hasAny(['q', 'category']))
            <a href="{{ route('admin.products.index') }}" class="text-sm text-[#6b6b6b] hover:text-ink">Clear</a>
        @endif
    </form>

    <div class="mt-6 overflow-x-auto bg-white">
        <table class="w-full min-w-[48rem] text-sm">
            <thead class="text-left text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">
                <tr>
                    <th class="px-5 py-3">Product</th>
                    <th class="px-5 py-3">Category</th>
                    <th class="px-5 py-3">SKU</th>
                    <th class="px-5 py-3 text-right">Price (TZS)</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr class="border-t border-[#eceae4]">
                        <td class="px-5 py-3">
                            <a href="{{ route('admin.products.show', $product) }}" class="flex items-center gap-3">
                                <img src="{{ $product->imageUrl() }}" alt="" class="h-26 w-26 p-2 shrink-0 border-line border object-contain">
                                <span>
                                    <span class="block font-semibold hover:underline">{{ $product->name }}</span>
                                    <span class="block text-xs text-[#6b6b6b]">{{ $product->label }}@if ($product->varieties) · {{ implode(', ', $product->varieties) }}@endif</span>
                                </span>
                            </a>
                        </td>
                        <td class="px-5 py-3">{{ $categories[$product->category] ?? $product->category }}</td>
                        <td class="px-5 py-3 text-[#6b6b6b]">{{ $product->sku }}</td>
                        <td class="px-5 py-3 text-right tabular-nums">{{ number_format($product->price) }}</td>
                        <td class="px-5 py-3">
                            <span class="inline-block px-2 py-0.5 text-xs font-semibold {{ $product->is_active ? 'bg-[#e6f4ea] text-[#1f7a3e]' : 'bg-[#f1f1ee] text-[#6b6b6b]' }}">{{ $product->is_active ? 'Active' : 'Hidden' }}</span>
                        </td>
                        <td class="px-5 py-3 text-right">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('admin.products.show', $product) }}" class="text-xs font-semibold bg-ink/10 p-1.5 rounded-full hover:underline">
                                    <i data-lucide="eye" class="h-4 w-4"></i>
                                </a>
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-xs font-semibold bg-primary/30 p-1.5 rounded-full hover:underline">
                                    <i data-lucide="edit" class="h-4 w-4"></i>
                                </a>
                                <form method="post" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete ' + {{ \Illuminate\Support\Js::from($product->name) }} + '? Quote requests keep the product name.')">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="text-xs bg-red-100 p-1.5 rounded-full text-red-600 hover:underline">
                                        <i data-lucide="trash-2" class="h-4 w-4"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-[#6b6b6b]">No products match that filter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
@endsection
