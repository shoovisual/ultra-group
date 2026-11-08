@extends('layouts.admin')

@section('title', 'Quote '.$quote->reference)
@section('subtitle', $quote->name.($quote->organization ? ' · '.$quote->organization : '').' · '.$quote->sourceLabel().' · received '.$quote->created_at->format('j M Y, H:i'))

@section('actions')
    <a href="{{ route('admin.quotes.show', $quote) }}" class="inline-flex h-9 w-9 items-center justify-center bg-ink/10 text-ink" aria-label="View {{ $quote->reference }}" title="View">
        <i data-lucide="eye" class="h-4 w-4"></i>
    </a>
    <a href="{{ route('admin.quotes.edit', $quote) }}" class="inline-flex h-9 w-9 items-center justify-center bg-primary/30 text-ink" aria-label="Edit {{ $quote->reference }}" title="Edit">
        <i data-lucide="edit" class="h-4 w-4"></i>
    </a>
    @include('admin.quotes.reject')
    <a href="{{ route('admin.quotes.index') }}" class="text-sm font-semibold hover:underline">All requests</a>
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
        $interestLabels = ['ppe' => 'PPE', 'workwear' => 'Workwear', 'uniforms' => 'Custom uniforms', 'bulk' => 'Bulk PPE supply'];
    @endphp

    <div class="grid gap-6 lg:grid-cols-[1fr_22rem]">
        <div class="min-w-0 space-y-6">
            <section class="bg-white">
                <div class="flex items-center justify-between border-b border-[#eceae4] px-5 py-4">
                    <h2 class="font-bold">Quotation lines</h2>
                    <span class="inline-block px-2 py-0.5 text-xs font-semibold {{ $statusTone[$quote->status] ?? '' }}">{{ $quote->statusLabel() }}</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[36rem] text-sm">
                        <thead class="text-left text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">
                            <tr>
                                <th class="px-5 py-3">Item</th>
                                <th class="px-5 py-3 text-right">Qty</th>
                                <th class="px-5 py-3 text-right">Unit price (TZS)</th>
                                <th class="px-5 py-3 text-right">Line total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($quote->items as $item)
                                <tr class="border-t border-[#eceae4]">
                                    <td class="px-5 py-3">
                                        <span class="font-medium">{{ $item->product_name }}</span>
                                        @if ($item->variety)<span class="block text-xs text-[#6b6b6b]">{{ $item->variety }}</span>@endif
                                    </td>
                                    <td class="px-5 py-3 text-right tabular-nums">{{ number_format($item->quantity) }}</td>
                                    <td class="px-5 py-3 text-right tabular-nums">{{ $item->unit_price === null ? '—' : number_format($item->unit_price) }}</td>
                                    <td class="px-5 py-3 text-right tabular-nums">{{ $item->unit_price === null ? '—' : number_format($item->lineTotal()) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-6 text-[#6b6b6b]">No product lines yet.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="border-t border-[#eceae4]">
                                <td colspan="3" class="px-5 py-4 text-right font-bold">Total (excl. VAT)</td>
                                <td class="px-5 py-4 text-right text-lg font-bold tabular-nums">{{ $quote->isPriced() ? 'TZS '.number_format($quote->total()) : '—' }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>

            <section class="bg-white p-5">
                <h2 class="font-bold">Notes to the client</h2>
                <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-[#3d3d3d]">{{ $quote->admin_notes ?: 'No notes yet.' }}</p>
                @if ($quote->valid_until)
                    <p class="mt-4 text-sm text-[#6b6b6b]">Valid until {{ $quote->valid_until->format('j M Y') }}.</p>
                @endif
            </section>
        </div>

        <aside class="space-y-6">
            <section class="bg-white p-5 text-sm">
                <h2 class="font-bold">Client</h2>
                <dl class="mt-3 space-y-2">
                    <div><dt class="text-xs text-[#8a8a8a]">Name</dt><dd class="font-medium">{{ $quote->name }}</dd></div>
                    @if ($quote->organization)<div><dt class="text-xs text-[#8a8a8a]">Organization</dt><dd>{{ $quote->organization }}</dd></div>@endif
                    <div><dt class="text-xs text-[#8a8a8a]">Email</dt><dd><a href="mailto:{{ $quote->email }}" class="hover:underline">{{ $quote->email }}</a></dd></div>
                    @if ($quote->phone)<div><dt class="text-xs text-[#8a8a8a]">Phone</dt><dd><a href="tel:{{ $quote->phone }}" class="hover:underline">{{ $quote->phone }}</a></dd></div>@endif
                    @if ($quote->interests)<div><dt class="text-xs text-[#8a8a8a]">Interested in</dt><dd>{{ collect($quote->interests)->map(fn ($i) => $interestLabels[$i] ?? $i)->join(', ') }}</dd></div>@endif
                    @if ($quote->quantity_note)<div><dt class="text-xs text-[#8a8a8a]">Approximate quantity</dt><dd>{{ $quote->quantity_note }}</dd></div>@endif
                    @if ($quote->location)<div><dt class="text-xs text-[#8a8a8a]">Delivery location</dt><dd>{{ $quote->location }}</dd></div>@endif
                </dl>
                @if ($quote->message)
                    <p class="mt-4 text-xs text-[#8a8a8a]">Requirements</p>
                    <p class="mt-1 whitespace-pre-line leading-relaxed text-[#3d3d3d]">{{ $quote->message }}</p>
                @endif
            </section>

            @if ($quote->isPriced())
                <section class="bg-white p-5">
                    <h2 class="font-bold">Client copy</h2>
                    <a href="{{ $publicUrl }}" target="_blank" class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold hover:underline">
                        Open client view
                        <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                    </a>
                    <a href="{{ route('admin.quotes.pdf', $quote) }}" target="_blank" rel="noopener" class="mt-3 flex items-center gap-1.5 text-sm font-semibold hover:underline">
                        Download PDF
                        <i data-lucide="download" class="h-4 w-4"></i>
                    </a>
                </section>
            @endif
        </aside>
    </div>
@endsection
