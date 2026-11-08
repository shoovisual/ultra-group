@extends('layouts.admin')

@section('title', 'Quote requests')
@section('subtitle', 'Requests from the product pages, homepage and contact form.')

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

    <div class="flex flex-wrap items-center justify-between gap-4">
        <nav class="flex flex-wrap gap-1 text-sm" aria-label="Filter by status">
            <a href="{{ route('admin.quotes.index', request()->only('q')) }}" @class(['px-3 py-2', 'bg-ink text-white' => ! $status, 'bg-white hover:bg-[#eceae4]' => $status])>All <span class="opacity-60">{{ $counts->sum() }}</span></a>
            @foreach (\App\Models\QuoteRequest::STATUSES as $key => $label)
                <a href="{{ route('admin.quotes.index', ['status' => $key] + request()->only('q')) }}" @class(['px-3 py-2', 'bg-ink text-white' => $status === $key, 'bg-white hover:bg-[#eceae4]' => $status !== $key])>{{ $label }} <span class="opacity-60">{{ $counts[$key] ?? 0 }}</span></a>
            @endforeach
        </nav>
        <form method="get" class="flex items-center gap-2">
            @if ($status)<input type="hidden" name="status" value="{{ $status }}">@endif
            <input name="q" value="{{ request('q') }}" placeholder="Search name, company, reference" class="h-10 w-64 border border-[#e4e2dc] bg-white px-3 text-sm outline-none focus:border-ink">
            <button type="submit" class="h-10 bg-ink px-4 text-sm font-semibold text-white">Search</button>
        </form>
    </div>

    <div class="mt-6 overflow-x-auto bg-white">
        <table class="w-full min-w-[56rem] text-sm">
            <thead class="text-left text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">
                <tr>
                    <th class="px-5 py-3">Reference</th>
                    <th class="px-5 py-3">Client</th>
                    <th class="px-5 py-3">Request</th>
                    <th class="px-5 py-3">Source</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Total (TZS)</th>
                    <th class="px-5 py-3">Received</th>
                    <th class="px-5 py-3"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($quotes as $quote)
                    <tr class="border-t border-[#eceae4] hover:bg-[#faf9f6]">
                        <td class="px-5 py-3 font-semibold"><a href="{{ route('admin.quotes.show', $quote) }}" class="hover:underline">{{ $quote->reference }}</a></td>
                        <td class="px-5 py-3">{{ $quote->name }}<span class="block text-xs text-[#6b6b6b]">{{ $quote->organization ?: $quote->email }}</span></td>
                        <td class="max-w-xs px-5 py-3 text-[#3d3d3d]">
                            @if ($quote->items->isNotEmpty())
                                {{ $quote->items->map(fn ($i) => $i->quantity.' × '.$i->label())->take(3)->join(', ') }}@if ($quote->items->count() > 3)…@endif
                            @else
                                {{ Str::limit($quote->message, 70) }}
                            @endif
                        </td>
                        <td class="px-5 py-3 text-[#6b6b6b]">{{ $quote->sourceLabel() }}</td>
                        <td class="px-5 py-3"><span class="inline-block px-2 py-0.5 text-xs font-semibold {{ $statusTone[$quote->status] ?? '' }}">{{ $quote->statusLabel() }}</span></td>
                        <td class="px-5 py-3 text-right tabular-nums">{{ $quote->isPriced() ? number_format($quote->total()) : '—' }}</td>
                        <td class="px-5 py-3 text-[#6b6b6b]" title="{{ $quote->created_at }}">{{ $quote->created_at->diffForHumans() }}</td>
                        <td class="px-5 py-3 text-right">
                            <div class="flex items-center justify-end gap-3">
                                <a href="{{ route('admin.quotes.show', $quote) }}" class="inline-flex rounded-full bg-ink/10 p-2.5 text-ink" aria-label="View {{ $quote->reference }}" title="View">
                                    <i data-lucide="eye" class="h-3.5 w-3.5"></i>
                                </a>
                                <a href="{{ route('admin.quotes.edit', $quote) }}" class="inline-flex rounded-full bg-primary/30 p-2.5 text-ink" aria-label="Edit {{ $quote->reference }}" title="Edit">
                                    <i data-lucide="edit" class="h-3.5 w-3.5"></i>
                                </a>
                                @include('admin.quotes.reject')
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-5 py-10 text-center text-[#6b6b6b]">No quote requests here yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $quotes->links() }}</div>
@endsection
