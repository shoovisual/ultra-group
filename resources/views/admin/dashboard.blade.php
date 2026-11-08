@extends('layouts.admin')

@section('title', 'Dashboard')
@section('subtitle', 'What needs attention today.')

@section('content')
    @php
        $statusTone = [
            'new' => 'bg-primary text-ink',
            'in_review' => 'bg-[#e8f0fe] text-[#1a4fb4]',
            'quoted' => 'bg-[#e6f4ea] text-[#1f7a3e]',
            'accepted' => 'bg-[#171717] text-white',
            'declined' => 'bg-[#f1f1ee] text-[#6b6b6b]',
        ];
    @endphp

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            ['New requests', $counts['new'] ?? 0, route('admin.quotes.index', ['status' => 'new']), 'Waiting for a first look.'],
            ['In review', $counts['in_review'] ?? 0, route('admin.quotes.index', ['status' => 'in_review']), 'Being priced by the team.'],
            ['Quoted', $counts['quoted'] ?? 0, route('admin.quotes.index', ['status' => 'quoted']), 'Sent and awaiting a decision.'],
            ['Active products', $activeProductCount.' / '.$productCount, route('admin.products.index'), 'Visible on the website.'],
        ] as [$label, $value, $href, $hint])
            <a href="{{ $href }}" class="block bg-white p-5 transition hover:shadow-sm">
                <p class="text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">{{ $label }}</p>
                <p class="mt-2 text-3xl font-bold tracking-[-0.03em]">{{ $value }}</p>
                <p class="mt-1 text-xs text-[#6b6b6b]">{{ $hint }}</p>
            </a>
        @endforeach
    </div>

    <section class="mt-8 bg-white">
        <div class="flex items-center justify-between border-b border-[#eceae4] px-5 py-4">
            <h2 class="font-bold">Latest quote requests</h2>
            <a href="{{ route('admin.quotes.index') }}" class="text-sm font-semibold hover:underline">View all</a>
        </div>
        @if ($quotes->isEmpty())
            <p class="px-5 py-10 text-sm text-[#6b6b6b]">Requests from the website quote forms and product pages will appear here.</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full min-w-[44rem] text-sm">
                    <thead class="text-left text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">
                        <tr>
                            <th class="px-5 py-3">Reference</th>
                            <th class="px-5 py-3">Client</th>
                            <th class="px-5 py-3">Items</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3">Received</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($quotes as $quote)
                            <tr class="border-t border-[#eceae4] hover:bg-[#faf9f6]">
                                <td class="px-5 py-3 font-semibold"><a href="{{ route('admin.quotes.show', $quote) }}" class="hover:underline">{{ $quote->reference }}</a></td>
                                <td class="px-5 py-3">{{ $quote->name }}<span class="block text-xs text-[#6b6b6b]">{{ $quote->organization ?: $quote->email }}</span></td>
                                <td class="px-5 py-3 text-[#3d3d3d]">{{ $quote->items->isNotEmpty() ? $quote->items->pluck('product_name')->unique()->take(2)->join(', ').($quote->items->count() > 2 ? '…' : '') : Str::limit($quote->message, 50) }}</td>
                                <td class="px-5 py-3"><span class="inline-block px-2 py-0.5 text-xs font-semibold {{ $statusTone[$quote->status] ?? '' }}">{{ $quote->statusLabel() }}</span></td>
                                <td class="px-5 py-3 text-[#6b6b6b]">{{ $quote->created_at->diffForHumans() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
