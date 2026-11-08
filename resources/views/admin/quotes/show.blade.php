@extends('layouts.admin')

@section('title', 'Quote '.$quote->reference)
@section('subtitle', $quote->name.($quote->organization ? ' · '.$quote->organization : '').' · '.$quote->sourceLabel().' · received '.$quote->created_at->format('j M Y, H:i'))

@section('actions')
    <a href="{{ route('admin.quotes.show', $quote) }}" class="inline-flex h-9 w-9 items-center justify-center bg-ink/10 text-ink" aria-label="View {{ $quote->reference }}" title="View">
        <i data-lucide="eye" class="h-4 w-4"></i>
    </a>
    @include('admin.quotes.reject')
    <a href="{{ route('admin.quotes.index') }}" class="text-sm font-semibold hover:underline">All requests</a>
@endsection

@section('content')
    @php
        $field = 'h-10 w-full border border-[#e4e2dc] bg-white px-3 text-sm outline-none focus:border-ink';
        $statusTone = [
            'new' => 'bg-primary text-ink',
            'in_review' => 'bg-[#e8f0fe] text-[#1a4fb4]',
            'quoted' => 'bg-[#e6f4ea] text-[#1f7a3e]',
            'accepted' => 'bg-[#171717] text-white',
            'declined' => 'bg-[#f1f1ee] text-[#6b6b6b]',
        ];
        $interestLabels = ['ppe' => 'PPE', 'workwear' => 'Workwear', 'uniforms' => 'Custom uniforms', 'bulk' => 'Bulk PPE supply'];
        $storeUrl = route('admin.quotes.lines.store', $quote, false);
        $lineUrlBase = route('admin.quotes.lines.update', [$quote, 0], false);
    @endphp

    <div class="grid gap-6 lg:grid-cols-[1fr_22rem]">
        <form method="post" action="{{ route('admin.quotes.update', $quote) }}" class="min-w-0 space-y-6">
            @csrf
            @method('put')

            <section class="bg-white">
                <div class="flex items-center justify-between border-b border-[#eceae4] px-5 py-4">
                    <h2 class="font-bold">Quotation lines</h2>
                    <span class="inline-block px-2 py-0.5 text-xs font-semibold {{ $statusTone[$quote->status] ?? '' }}">{{ $quote->statusLabel() }}</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[40rem] text-sm">
                        <thead class="text-left text-[11px] font-semibold tracking-[0.14em] text-[#8a8a8a] uppercase">
                            <tr>
                                <th class="px-5 py-3">Item</th>
                                <th class="w-28 px-3 py-3">Qty</th>
                                <th class="w-40 px-3 py-3">Unit price (TZS)</th>
                                <th class="w-36 px-3 py-3 text-right">Line total</th>
                                <th class="w-20 px-3 py-3 text-center">Remove</th>
                            </tr>
                        </thead>
                        <tbody data-lines>
                            @forelse ($quote->items as $item)
                                <tr class="border-t border-[#eceae4]" data-line="{{ $item->id }}">
                                    <td class="px-5 py-3">
                                        <span class="font-medium" data-line-name>{{ $item->product_name }}</span>
                                        @if ($item->variety)<span class="block text-xs text-[#6b6b6b]" data-line-variety>{{ $item->variety }}</span>@endif
                                        @if ($item->product && $item->unit_price === null)
                                            <span class="block text-xs text-[#8a8a8a]">Catalogue price TZS {{ number_format($item->product->price) }}</span>
                                        @endif
                                    </td>
                                    <td class="px-3 py-3"><input name="items[{{ $item->id }}][quantity]" data-qty type="number" min="1" value="{{ old("items.$item->id.quantity", $item->quantity) }}" class="{{ $field }}"></td>
                                    <td class="px-3 py-3"><input name="items[{{ $item->id }}][unit_price]" data-price type="number" min="0" step="1" value="{{ old("items.$item->id.unit_price", $item->unit_price) }}" placeholder="{{ $item->product?->price }}" class="{{ $field }}"></td>
                                    <td class="px-3 py-3 text-right tabular-nums" data-line-total>{{ $item->unit_price === null ? '—' : number_format($item->lineTotal()) }}</td>
                                    <td class="px-3 py-3 text-center">
                                        <button type="button" data-remove class="inline-flex h-9 w-9 items-center justify-center text-[#b42318] transition hover:bg-[#fff5f3]" aria-label="Remove {{ $item->product_name }}">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr data-empty><td colspan="5" class="px-5 py-6 text-sm text-[#6b6b6b]">No product lines yet. Add the items you are quoting below.</td></tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="border-t border-[#eceae4]">
                                <td class="px-5 py-4" colspan="5">
                                    <p class="text-sm font-medium">Add a line (Product)</p>
                                    <div class="mt-3 flex flex-col gap-2 lg:flex-row lg:items-center" data-add-panel>
                                        <select name="new_product_id" data-new-product class="{{ $field }} lg:min-w-0 lg:flex-1">
                                            <option value="">Catalogue product...</option>
                                            @foreach ($products as $product)
                                                <option value="{{ $product->id }}" data-price="{{ $product->price }}" data-varieties="{{ json_encode(array_values(array_filter($product->varieties ?? []))) }}" @selected((string) old('new_product_id') === (string) $product->id)>{{ $product->name }}</option>
                                            @endforeach
                                        </select>
                                        <select name="new_variety" data-new-variety data-selected="{{ old('new_variety') }}" class="{{ $field }} lg:w-48">
                                            <option value="">Select variety</option>
                                        </select>
                                        <input name="new_quantity" data-new-qty type="number" min="1" placeholder="Quantity" value="{{ old('new_quantity') }}" class="{{ $field }} lg:w-32">
                                        <input name="new_unit_price" data-new-price type="number" min="0" placeholder="Unit Price" value="{{ old('new_unit_price') }}" class="{{ $field }} lg:w-36">
                                        <button type="button" data-add-line class="inline-flex h-10 shrink-0 items-center justify-center bg-ink px-5 text-sm font-semibold text-white transition hover:bg-black">Add +</button>
                                    </div>
                                    <p data-line-message hidden class="mt-2 text-sm text-[#b42318]"></p>
                                </td>
                            </tr>
                            <tr class="border-t border-[#eceae4]">
                                <td colspan="3" class="px-5 py-4 text-right font-bold">Total (excl. VAT)</td>
                                <td class="px-3 py-4 text-right text-lg font-bold tabular-nums" data-lines-total>{{ $quote->isPriced() ? 'TZS '.number_format($quote->total()) : '—' }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </section>

            <section class="bg-white p-5">
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block text-sm font-medium">Status
                        <select name="status" class="{{ $field }} mt-1.5">
                            @foreach (\App\Models\QuoteRequest::STATUSES as $key => $label)
                                <option value="{{ $key }}" @selected(old('status', $quote->status) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="block text-sm font-medium">Valid until
                        <input name="valid_until" type="date" value="{{ old('valid_until', $quote->valid_until?->format('Y-m-d')) }}" class="{{ $field }} mt-1.5">
                    </label>
                    <label class="block text-sm font-medium sm:col-span-2">Notes to the client <span class="font-normal text-[#8a8a8a]">(delivery, lead time, branding, payment terms)</span>
                        <textarea name="admin_notes" rows="4" class="mt-1.5 w-full border border-[#e4e2dc] bg-white px-3 py-2.5 text-sm outline-none focus:border-ink">{{ old('admin_notes', $quote->admin_notes ?? \App\Models\QuoteRequest::DEFAULT_NOTES) }}</textarea>
                    </label>
                </div>
                <div class="mt-5 flex flex-wrap items-center gap-4">
                    <button type="submit" class="inline-flex items-center gap-2 bg-ink px-5 py-3 text-sm font-semibold text-white transition hover:bg-black">Save quotation</button>
                    <span class="text-xs text-[#8a8a8a]">Saving updates prices and notes without emailing the client.</span>
                </div>
            </section>
        </form>

        <aside class="space-y-6">
            <section class="bg-white p-5">
                <h2 class="font-bold">Send to client</h2>
                <div data-send-ready @class(['hidden' => ! $quote->isPriced()])>
                    <p class="mt-2 text-sm text-[#6b6b6b]">Emails quotation {{ $quote->reference }} for <strong data-quote-total>TZS {{ number_format($quote->total()) }}</strong> to {{ $quote->email }} and marks it as quoted.</p>
                    <form method="post" action="{{ route('admin.quotes.send', $quote) }}" class="mt-4" onsubmit="return confirm('Send this quotation to {{ $quote->email }}?');">
                        @csrf
                        <button type="submit" class="inline-flex w-full items-center justify-between bg-primary px-4 py-3 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">
                            {{ $quote->quoted_at ? 'Send again' : 'Send quotation' }}
                            <i data-lucide="send" class="h-4 w-4"></i>
                        </button>
                    </form>
                    @if ($quote->quoted_at)
                        <p class="mt-3 text-xs text-[#6b6b6b]">Last sent {{ $quote->quoted_at->format('j M Y, H:i') }}.</p>
                    @endif
                    <a href="{{ $publicUrl }}" target="_blank" class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold hover:underline">
                        Open client view
                        <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
                    </a>
                    <a href="{{ route('admin.quotes.pdf', $quote) }}" target="_blank" rel="noopener" class="mt-3 flex items-center gap-1.5 text-sm font-semibold hover:underline">
                        Download PDF
                        <i data-lucide="download" class="h-4 w-4"></i>
                    </a>
                </div>
                <p data-send-waiting @class(['mt-2 text-sm text-[#6b6b6b]', 'hidden' => $quote->isPriced()])>Add a unit price to every line, then the quotation can be sent.</p>
            </section>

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

            <form method="post" action="{{ route('admin.quotes.destroy', $quote) }}" onsubmit="return confirm('Delete quote request {{ $quote->reference }}?');">
                @csrf
                @method('delete')
                <button type="submit" class="text-sm text-[#b42318] hover:underline">Delete this request</button>
            </form>
        </aside>
    </div>

    <script>
        const linesBody = document.querySelector('[data-lines]');
        const totalCell = document.querySelector('[data-lines-total]');
        const quoteTotals = document.querySelectorAll('[data-quote-total]');
        const sendReady = document.querySelector('[data-send-ready]');
        const sendWaiting = document.querySelector('[data-send-waiting]');
        const productSelect = document.querySelector('[data-new-product]');
        const varietySelect = document.querySelector('[data-new-variety]');
        const priceInput = document.querySelector('[data-new-price]');
        const qtyInput = document.querySelector('[data-new-qty]');
        const addPanel = document.querySelector('[data-add-panel]');
        const addButton = document.querySelector('[data-add-line]');
        const lineMessage = document.querySelector('[data-line-message]');
        const fieldClass = @json($field);
        const storeUrl = @json($storeUrl);
        const lineUrl = (id) => @json($lineUrlBase).replace(/\/0$/, '/' + id);
        const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
        const money = new Intl.NumberFormat('en-US');
        const saveTimers = new Map();

        const fillVarieties = () => {
            if (! productSelect || ! varietySelect) return;

            const option = productSelect.selectedOptions[0];
            const selected = varietySelect.dataset.selected || '';
            let varieties = [];

            try {
                varieties = JSON.parse(option?.dataset.varieties || '[]');
            } catch (error) {
                varieties = [];
            }

            varietySelect.replaceChildren();

            const placeholder = document.createElement('option');
            placeholder.value = '';
            placeholder.textContent = 'Select variety';
            varietySelect.appendChild(placeholder);

            varieties.forEach((name) => {
                const item = document.createElement('option');
                item.value = name;
                item.textContent = name;
                item.selected = name === selected;
                varietySelect.appendChild(item);
            });
        };

        const showMessage = (text, ok = false) => {
            if (! lineMessage) return;
            lineMessage.hidden = text === '';
            lineMessage.textContent = text;
            lineMessage.classList.toggle('text-[#1f7a3e]', ok);
            lineMessage.classList.toggle('text-[#b42318]', ! ok);
        };

        const paint = () => {
            const rows = [...linesBody.querySelectorAll('[data-line]')];
            let sum = 0;
            let priced = rows.length > 0;

            rows.forEach((row) => {
                const qty = Number(row.querySelector('[data-qty]')?.value);
                const priceValue = row.querySelector('[data-price]')?.value ?? '';
                const price = priceValue === '' ? null : Number(priceValue);
                const cell = row.querySelector('[data-line-total]');

                if (price === null || Number.isNaN(price) || ! qty) {
                    if (cell) cell.textContent = '—';
                    priced = false;
                    return;
                }

                const line = qty * price;
                if (cell) cell.textContent = money.format(line);
                sum += line;
            });

            const label = priced ? `TZS ${money.format(sum)}` : '—';
            if (totalCell) totalCell.textContent = label;
            quoteTotals.forEach((node) => { node.textContent = priced ? label : 'TZS 0'; });
            sendReady?.classList.toggle('hidden', ! priced);
            sendWaiting?.classList.toggle('hidden', priced);
        };

        const saveLine = async (row) => {
            const qty = row.querySelector('[data-qty]')?.value;
            const price = row.querySelector('[data-price]')?.value ?? '';

            if (! qty) return;

            const response = await fetch(lineUrl(row.dataset.line), {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    quantity: Number(qty),
                    unit_price: price === '' ? null : Number(price),
                }),
            });

            if (! response.ok) showMessage('That price or quantity could not be saved.');
        };

        const scheduleSave = (row) => {
            const id = row.dataset.line;
            clearTimeout(saveTimers.get(id));
            saveTimers.set(id, setTimeout(() => saveLine(row), 350));
        };

        const input = (className) => {
            const field = document.createElement('input');
            field.className = className;
            return field;
        };

        const appendLine = (item) => {
            linesBody.querySelector('[data-empty]')?.remove();

            const row = document.createElement('tr');
            row.className = 'border-t border-[#eceae4]';
            row.dataset.line = item.id;

            const nameCell = document.createElement('td');
            nameCell.className = 'px-5 py-3';
            const name = document.createElement('span');
            name.className = 'font-medium';
            name.dataset.lineName = '';
            name.textContent = item.name;
            nameCell.append(name);
            if (item.variety) {
                const variety = document.createElement('span');
                variety.className = 'block text-xs text-[#6b6b6b]';
                variety.textContent = item.variety;
                nameCell.append(variety);
            }

            const qtyCell = document.createElement('td');
            qtyCell.className = 'px-3 py-3';
            const qty = input(fieldClass);
            qty.name = `items[${item.id}][quantity]`;
            qty.type = 'number';
            qty.min = '1';
            qty.dataset.qty = '';
            qty.value = item.quantity;
            qtyCell.append(qty);

            const priceCell = document.createElement('td');
            priceCell.className = 'px-3 py-3';
            const price = input(fieldClass);
            price.name = `items[${item.id}][unit_price]`;
            price.type = 'number';
            price.min = '0';
            price.step = '1';
            price.dataset.price = '';
            price.value = item.unit_price;
            priceCell.append(price);

            const total = document.createElement('td');
            total.className = 'px-3 py-3 text-right tabular-nums';
            total.dataset.lineTotal = '';

            const removeCell = document.createElement('td');
            removeCell.className = 'px-3 py-3 text-center';
            const remove = document.createElement('button');
            remove.type = 'button';
            remove.dataset.remove = '';
            remove.className = 'inline-flex h-9 w-9 items-center justify-center text-[#b42318] transition hover:bg-[#fff5f3]';
            remove.setAttribute('aria-label', `Remove ${item.name}`);
            remove.innerHTML = '<svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>';
            removeCell.append(remove);

            row.append(nameCell, qtyCell, priceCell, total, removeCell);
            linesBody.append(row);
        };

        const addLine = async () => {
            if (! addButton || addButton.disabled) return;

            addButton.disabled = true;
            showMessage('');

            try {
                const response = await fetch(storeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({
                        product_id: productSelect?.value || null,
                        variety: varietySelect?.value || null,
                        quantity: qtyInput?.value === '' ? null : Number(qtyInput.value),
                        unit_price: priceInput?.value === '' ? null : Number(priceInput.value),
                    }),
                });

                const data = await response.json().catch(() => ({}));

                if (! response.ok) {
                    const errors = data.errors ?? {};
                    showMessage(errors.product_id?.[0] || errors.variety?.[0] || errors.quantity?.[0] || errors.unit_price?.[0] || 'The line could not be added.');
                    return;
                }

                appendLine(data.item);
                if (productSelect) productSelect.value = '';
                if (varietySelect) varietySelect.dataset.selected = '';
                fillVarieties();
                if (qtyInput) qtyInput.value = '';
                if (priceInput) priceInput.value = '';
                paint();
                showMessage('Line added.', true);
            } finally {
                addButton.disabled = false;
            }
        };

        productSelect?.addEventListener('change', () => {
            if (varietySelect) varietySelect.dataset.selected = '';
            fillVarieties();

            const price = productSelect.selectedOptions[0]?.dataset.price ?? '';

            if (priceInput && price !== '' && priceInput.value === '') {
                priceInput.value = price;
            }

            if (qtyInput && qtyInput.value === '') {
                qtyInput.value = '1';
            }
        });

        linesBody?.addEventListener('input', (event) => {
            const row = event.target.closest('[data-line]');
            if (! row || ! event.target.matches('[data-qty], [data-price]')) return;
            paint();
            scheduleSave(row);
        });

        const removeLine = async (row) => {
            const id = row.dataset.line;
            clearTimeout(saveTimers.get(id));
            saveTimers.delete(id);
            row.remove();

            if (! linesBody.querySelector('[data-line]')) {
                const empty = document.createElement('tr');
                empty.dataset.empty = '';
                const cell = document.createElement('td');
                cell.colSpan = 5;
                cell.className = 'px-5 py-6 text-sm text-[#6b6b6b]';
                cell.textContent = 'No product lines yet. Add the items you are quoting below.';
                empty.append(cell);
                linesBody.append(empty);
            }

            paint();

            const response = await fetch(lineUrl(id), {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
            });

            if (! response.ok) showMessage('That line could not be removed.');
        };

        linesBody?.addEventListener('click', (event) => {
            const button = event.target.closest('[data-remove]');
            const row = button?.closest('[data-line]');
            if (! row) return;
            removeLine(row);
        });

        addButton?.addEventListener('click', addLine);
        addPanel?.addEventListener('keydown', (event) => {
            if (event.key !== 'Enter') return;
            event.preventDefault();
            addLine();
        });

        linesBody?.closest('form')?.addEventListener('submit', () => {
            saveTimers.forEach((timer) => clearTimeout(timer));
        });

        if (productSelect?.value) fillVarieties();
    </script>
@endsection
