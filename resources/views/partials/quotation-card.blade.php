@php
    use App\Models\Setting;
    $notes = $quote->admin_notes ?? \App\Models\QuoteRequest::DEFAULT_NOTES;
@endphp

<article class="bg-white p-4 sm:p-10">
    <div class="flex flex-wrap items-start justify-between gap-6 border-b border-[#eceae4] pb-6">
        <div>
            <x-section-header>Quotation</x-section-header>
            <h1 class="mt-3 text-3xl font-bold tracking-[-0.03em]">{{ $quote->reference }}</h1>
            <p class="mt-2 text-sm text-[#6b6b6b]">Issued {{ ($quote->quoted_at ?? $quote->updated_at)->format('j F Y') }}@if ($quote->valid_until) · Valid until {{ $quote->valid_until->format('j F Y') }}@endif</p>
        </div>
        <img src="{{ $logoSrc ?? asset('images/main-logo.svg') }}" alt="Ultra Solutions" class="w-32">
    </div>

    <div class="mt-6 grid gap-6 text-sm sm:grid-cols-2">
        <div>
            <p class="text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">Prepared for</p>
            <p class="mt-2 font-bold">{{ $quote->name }}</p>
            @if ($quote->organization)<p>{{ $quote->organization }}</p>@endif
            <p class="text-[#6b6b6b]">{{ $quote->email }}</p>
            @if ($quote->phone)<p class="text-[#6b6b6b]">{{ $quote->phone }}</p>@endif
        </div>
        <div>
            <p class="text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">From</p>
            <p class="mt-2 font-bold">Ultra Solutions Limited</p>
            <p>{{ Setting::get('address') }}</p>
            <p>{{ trim(Setting::get('po_box').', '.Setting::get('city'), ', ') }}</p>
            <p class="text-[#6b6b6b]">{{ Setting::get('email') }} · {{ Setting::get('phone') }}</p>
        </div>
    </div>

    <table class="mt-8 w-full text-sm">
        <thead>
            <tr class="bg-off-white text-left text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">
                <th class="px-2 py-3 sm:px-3">Item</th>
                <th class="px-2 py-3 text-right sm:px-3">Qty</th>
                <th class="px-2 py-3 text-right sm:px-3">Unit <span class="hidden sm:inline">(TZS)</span></th>
                <th class="px-2 py-3 text-right sm:px-3">Total <span class="hidden sm:inline">(TZS)</span></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($quote->items as $item)
                <tr class="border-b border-[#eceae4]">
                    <td class="px-2 py-3 font-medium sm:px-3">{{ $item->label() }}</td>
                    <td class="px-2 py-3 text-right whitespace-nowrap tabular-nums sm:px-3">{{ number_format($item->quantity) }}</td>
                    <td class="px-2 py-3 text-right whitespace-nowrap tabular-nums sm:px-3">{{ number_format($item->unit_price) }}</td>
                    <td class="px-2 py-3 text-right whitespace-nowrap tabular-nums sm:px-3">{{ number_format($item->lineTotal()) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="px-2 py-4 text-right font-bold sm:px-3">Total (excl. VAT)</td>
                <td class="px-2 py-4 text-right text-lg font-bold whitespace-nowrap tabular-nums sm:px-3">TZS {{ number_format($quote->total()) }}</td>
            </tr>
        </tfoot>
    </table>

    @if (filled($notes))
        <div class="mt-6 border-l-2 border-primary bg-off-white px-4 py-3 text-sm leading-relaxed whitespace-pre-line text-[#3d3d3d]">{{ $notes }}</div>
    @endif

    <div class="mt-8 flex flex-wrap items-center gap-4 border-t border-[#eceae4] pt-6">
        <a href="mailto:{{ Setting::get('email') }}?subject={{ rawurlencode('Quotation '.$quote->reference) }}" class="inline-flex items-center gap-2 bg-primary px-5 py-3 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">
            Confirm or discuss this quotation
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
        </a>
        <a href="{{ Setting::telHref(Setting::get('phone')) }}" class="text-sm font-semibold hover:underline">Call {{ Setting::get('phone') }}</a>
        @if ($showTools ?? false)
            <a href="{{ $pdfUrl }}" target="_blank" rel="noopener" class="ml-auto text-sm text-[#6b6b6b] hover:text-ink">Download PDF</a>
            <button type="button" onclick="window.print()" class="text-sm text-[#6b6b6b] hover:text-ink">Print</button>
        @endif
    </div>
</article>
