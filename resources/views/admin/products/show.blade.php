@extends('layouts.admin')

@section('title', $product->name)
@section('subtitle', ($product->sku ?: 'No SKU').' · '.($categories[$product->category] ?? $product->category))

@section('actions')
    <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex items-center gap-2 bg-primary px-4 py-2 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">Edit</a>
    <form method="post" action="{{ route('admin.products.destroy', $product) }}" onsubmit="return confirm('Delete ' + {{ \Illuminate\Support\Js::from($product->name) }} + '? Quote requests keep the product name.')">
        @csrf
        @method('delete')
        <button type="submit" class="text-sm text-[#b42318] flex gap-2 items-center bg-red-100 p-2">
            Delete <i data-lucide="trash-2" class="h-4 w-4"></i>
        </button>
    </form>
    <a href="{{ route('product', $product->slug) }}" target="_blank" class="text-sm text-[#6b6b6b] hover:text-ink flex gap-2 items-center">View on site <i data-lucide="arrow-up-right" class="h-4 w-4"></i></a>
@endsection

@section('content')
    @php
        $statusTone = [
            'new' => 'bg-primary text-ink',
            'in_review' => 'bg-[#e8f0fe] text-[#1a4fb4]',
            'quoted' => 'bg-[#e6f4ea] text-[#1f7a3e]',
            'accepted' => 'bg-[#171717] text-white',
            'declined' => 'bg-[#f1f1ee] text-[#6b6b6b]',
        ];
        $money = fn (int $amount) => 'TZS '.number_format($amount);
    @endphp

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['Views', number_format($viewsTotal), number_format($views30).' in the last 30 days'],
            ['Quotations', number_format($orders->count()), 'Requests that include this product'],
            ['Units requested', number_format($units), 'Across every quotation line'],
            ['Quoted value', $money($value), 'Sum of priced lines'],
        ] as [$label, $valueText, $hint])
            <div class="bg-white p-5">
                <p class="text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">{{ $label }}</p>
                <p class="mt-2 text-3xl font-bold tracking-[-0.03em]">{{ $valueText }}</p>
                <p class="mt-1 text-xs text-[#6b6b6b]">{{ $hint }}</p>
            </div>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="bg-white p-5">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="font-bold">Views</h2>
                    <p class="mt-1 text-xs text-[#6b6b6b]">One count per visitor each day on the public product page. Last 14 days.@unless ($product->is_active) Hidden products are not shown on the site, so they stop collecting views.@endunless</p>
                </div>
                <span class="px-2 py-0.5 text-xs font-semibold {{ $product->is_active ? 'bg-[#e6f4ea] text-[#1f7a3e]' : 'bg-[#f1f1ee] text-[#6b6b6b]' }}">{{ $product->is_active ? 'Active' : 'Hidden' }}</span>
            </div>
            @if ($days->sum('views') === 0)
                <p class="mt-8 text-sm text-[#6b6b6b]">No views in the last 14 days.</p>
            @else
                <div class="mt-6 flex h-36 items-end gap-1.5">
                    @foreach ($days as $day)
                        <div class="flex h-full min-w-0 flex-1 flex-col justify-end" title="{{ $day['label'] }}: {{ $day['views'] }} {{ \Illuminate\Support\Str::plural('view', $day['views']) }}">
                            <div class="w-full {{ $day['views'] > 0 ? 'bg-primary' : 'bg-[#eceae4]' }}" style="height: {{ $day['views'] > 0 ? $day['height'] : 4 }}%"></div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-2 flex gap-1.5 text-[10px] text-[#8a8a8a]">
                    @foreach ($days as $day)
                        <span class="min-w-0 flex-1 truncate text-center">{{ $loop->even ? '' : $day['label'] }}</span>
                    @endforeach
                </div>
            @endif
        </section>

        <section class="bg-white">
            <div class="flex items-center gap-4 border-b border-[#eceae4] px-5 py-4">
                <img src="{{ $product->imageUrl() }}" alt="" class="h-16 w-16 bg-[#f4f6f8] object-contain">
                <div>
                    <h2 class="font-bold">{{ $product->name }}</h2>
                    <p class="text-sm text-[#6b6b6b]">{{ $product->label }} · {{ $money($product->price) }}</p>
                </div>
            </div>
            <dl class="grid grid-cols-2 gap-px bg-[#eceae4] text-sm">
                <div class="bg-white px-5 py-4">
                    <dt class="text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">Catalogue price</dt>
                    <dd class="mt-1 font-semibold tabular-nums">{{ $money($product->price) }}</dd>
                </div>
                <div class="bg-white px-5 py-4">
                    <dt class="text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">Varieties</dt>
                    <dd class="mt-1">{{ $product->varieties ? implode(', ', $product->varieties) : 'None' }}</dd>
                </div>
            </dl>
            @if ($byVariety->isNotEmpty())
                <div class="border-t border-[#eceae4] px-5 py-4">
                    <h3 class="text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">Units by variety</h3>
                    <ul class="mt-3 space-y-2 text-sm">
                        @foreach ($byVariety as $variety => $row)
                            <li class="flex items-center justify-between gap-3">
                                <span>{{ $variety }}</span>
                                <span class="tabular-nums text-[#6b6b6b]">{{ number_format($row['quantity']) }} · {{ $row['quotations'] }} {{ \Illuminate\Support\Str::plural('quotation', $row['quotations']) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </section>
    </div>

    <section class="mt-6 bg-white">
        <div class="flex items-center justify-between border-b border-[#eceae4] px-5 py-4">
            <div>
                <h2 class="font-bold">Ordering</h2>
                <p class="mt-1 text-xs text-[#6b6b6b]">Quotations that include this product, including lines added by the team.</p>
            </div>
        </div>
        @if ($byStatus->isNotEmpty())
            <div class="grid gap-px bg-[#eceae4] sm:grid-cols-2 lg:grid-cols-5">
                @foreach (\App\Models\QuoteRequest::STATUSES as $key => $label)
                    <div class="bg-white px-5 py-4">
                        <p class="text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">{{ $label }}</p>
                        <p class="mt-1 text-xl font-bold tabular-nums">{{ $byStatus[$key]['quotations'] ?? 0 }}</p>
                        <p class="text-xs text-[#6b6b6b]">{{ number_format($byStatus[$key]['quantity'] ?? 0) }} units</p>
                    </div>
                @endforeach
            </div>
        @endif
        @if ($orders->isEmpty())
            <p class="px-5 py-10 text-sm text-[#6b6b6b]">No quotation has included this product yet.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[44rem] text-sm">
                    <thead class="text-left text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">
                        <tr>
                            <th class="px-5 py-3">Reference</th>
                            <th class="px-5 py-3">Client</th>
                            <th class="px-5 py-3">Variety</th>
                            <th class="px-5 py-3 text-right">Qty</th>
                            <th class="px-5 py-3 text-right">Value (TZS)</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Received</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders->take(12) as $order)
                            <tr class="border-t border-[#eceae4]">
                                <td class="px-5 py-3 font-semibold">
                                    @if ($order['quote'])
                                        <a href="{{ route('admin.quotes.show', $order['quote']) }}" class="hover:underline">{{ $order['quote']->reference }}</a>
                                    @endif
                                </td>
                                <td class="px-5 py-3">{{ $order['quote']?->name }}<span class="block text-xs text-[#6b6b6b]">{{ $order['quote']?->organization ?: $order['quote']?->email }}</span></td>
                                <td class="px-5 py-3 text-[#6b6b6b]">{{ $order['varieties']->isNotEmpty() ? $order['varieties']->join(', ') : '—' }}</td>
                                <td class="px-5 py-3 text-right tabular-nums">{{ number_format($order['quantity']) }}</td>
                                <td class="px-5 py-3 text-right tabular-nums">{{ $order['priced'] ? number_format($order['value']) : '—' }}</td>
                                <td class="px-5 py-3">
                                    @if ($order['quote'])
                                        <span class="inline-block px-2 py-0.5 text-xs font-semibold {{ $statusTone[$order['quote']->status] ?? '' }}">{{ $order['quote']->statusLabel() }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-[#6b6b6b]">{{ $order['quote']?->created_at?->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($orders->count() > 12)
                <p class="border-t border-[#eceae4] px-5 py-3 text-xs text-[#6b6b6b]">Showing the latest 12 of {{ $orders->count() }} quotations.</p>
            @endif
        @endif
    </section>

    <section class="mt-6 bg-white">
        <div class="border-b border-[#eceae4] px-5 py-4">
            <h2 class="font-bold">Related products</h2>
            <p class="mt-1 text-xs text-[#6b6b6b]">Other active and hidden products in {{ $categories[$product->category] ?? 'this category' }}, with views from the last 30 days.</p>
        </div>
        @if ($related->isEmpty())
            <p class="px-5 py-10 text-sm text-[#6b6b6b]">No other products share this category.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[40rem] text-sm">
                    <thead class="text-left text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">
                        <tr>
                            <th class="px-5 py-3">Product</th>
                            <th class="px-5 py-3 text-right">Views (30 days)</th>
                            <th class="px-5 py-3 text-right">Quotations</th>
                            <th class="px-5 py-3 text-right">Units</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($related as $item)
                            @php $stats = $relatedOrders[$item->id] ?? null; @endphp
                            <tr class="border-t border-[#eceae4]">
                                <td class="px-5 py-3">
                                    <a href="{{ route('admin.products.show', $item) }}" class="font-semibold hover:underline">{{ $item->name }}</a>
                                    <span class="block text-xs text-[#6b6b6b]">{{ $item->sku }}</span>
                                </td>
                                <td class="px-5 py-3 text-right tabular-nums">{{ number_format((int) ($relatedViews[$item->id] ?? 0)) }}</td>
                                <td class="px-5 py-3 text-right tabular-nums">{{ number_format((int) ($stats->quotations ?? 0)) }}</td>
                                <td class="px-5 py-3 text-right tabular-nums">{{ number_format((int) ($stats->units ?? 0)) }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-block px-2 py-0.5 text-xs font-semibold {{ $item->is_active ? 'bg-[#e6f4ea] text-[#1f7a3e]' : 'bg-[#f1f1ee] text-[#6b6b6b]' }}">{{ $item->is_active ? 'Active' : 'Hidden' }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
