<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\QuotationMail;
use App\Models\Product;
use App\Models\QuoteRequest;
use App\Support\QuotationPdf;
use App\Models\QuoteItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\View\View;
use Throwable;

class QuoteController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->get('status');

        $quotes = QuoteRequest::with('items')
            ->when($status && array_key_exists($status, QuoteRequest::STATUSES), fn ($q) => $q->where('status', $status))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%'.$request->q.'%';
                $q->where(fn ($w) => $w->where('name', 'like', $term)
                    ->orWhere('organization', 'like', $term)
                    ->orWhere('email', 'like', $term)
                    ->orWhere('reference', 'like', $term));
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $counts = QuoteRequest::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.quotes.index', [
            'quotes' => $quotes,
            'status' => $status,
            'counts' => $counts,
        ]);
    }

    public function show(QuoteRequest $quote): View
    {
        $this->markOpened($quote);
        $quote->load('items.product');

        return view('admin.quotes.view', [
            'quote' => $quote,
            'publicUrl' => URL::signedRoute('quotation.show', ['quote' => $quote]),
        ]);
    }

    public function edit(QuoteRequest $quote): View
    {
        $this->markOpened($quote);
        $quote->load('items.product');

        return view('admin.quotes.show', [
            'quote' => $quote,
            'products' => Product::ordered()->get(['id', 'name', 'price', 'varieties']),
            'publicUrl' => URL::signedRoute('quotation.show', ['quote' => $quote]),
        ]);
    }

    public function reject(QuoteRequest $quote): RedirectResponse
    {
        if ($quote->status !== 'declined') {
            $quote->update(['status' => 'declined']);
        }

        return back()->with('status', 'Quotation '.$quote->reference.' rejected.');
    }

    public function update(Request $request, QuoteRequest $quote): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:'.implode(',', array_keys(QuoteRequest::STATUSES))],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
            'valid_until' => ['nullable', 'date'],
            'items' => ['nullable', 'array'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'items.*.unit_price' => ['nullable', 'integer', 'min:0'],
        ]);

        foreach ($data['items'] ?? [] as $id => $row) {
            $item = $quote->items()->find($id);

            if (! $item) {
                continue;
            }

            $item->update([
                'quantity' => (int) $row['quantity'],
                'unit_price' => $row['unit_price'] === null || $row['unit_price'] === '' ? null : (int) $row['unit_price'],
            ]);
        }

        $quote->update([
            'status' => $data['status'],
            'admin_notes' => filled($data['admin_notes'] ?? null) ? $data['admin_notes'] : QuoteRequest::DEFAULT_NOTES,
            'valid_until' => $data['valid_until'] ?? $quote->valid_until?->toDateString() ?? now()->addDays(30)->toDateString(),
        ]);

        return redirect()->route('admin.quotes.edit', $quote)->with('status', 'Quotation saved.');
    }

    public function storeLine(Request $request, QuoteRequest $quote): JsonResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'variety' => ['nullable', 'string', 'max:80'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_price' => ['nullable', 'integer', 'min:0'],
        ], [
            'product_id.required' => 'Choose a catalogue product.',
            'quantity.required' => 'Enter a quantity.',
        ]);

        $product = Product::findOrFail($data['product_id']);
        $varieties = array_values(array_filter($product->varieties ?? []));
        $variety = trim((string) ($data['variety'] ?? ''));

        if ($varieties !== [] && ! in_array($variety, $varieties, true)) {
            throw ValidationException::withMessages(['variety' => 'Select a variety.']);
        }

        $typedPrice = $data['unit_price'] ?? null;
        $unitPrice = $typedPrice === null || $typedPrice === '' ? (int) $product->price : (int) $typedPrice;

        $item = $quote->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'variety' => $varieties === [] ? null : $variety,
            'quantity' => (int) $data['quantity'],
            'unit_price' => $unitPrice,
        ]);

        $quote->load('items');

        return response()->json([
            'item' => [
                'id' => $item->id,
                'name' => $item->product_name,
                'variety' => $item->variety,
                'quantity' => (int) $item->quantity,
                'unit_price' => (int) $item->unit_price,
            ],
            'total' => $quote->total(),
            'priced' => $quote->isPriced(),
        ]);
    }

    public function updateLine(Request $request, QuoteRequest $quote, QuoteItem $item): JsonResponse
    {
        abort_unless($item->quote_request_id === $quote->id, 404);

        $data = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_price' => ['nullable', 'integer', 'min:0'],
        ]);

        $item->update([
            'quantity' => (int) $data['quantity'],
            'unit_price' => $data['unit_price'] === null || $data['unit_price'] === '' ? null : (int) $data['unit_price'],
        ]);

        $quote->load('items');

        return response()->json([
            'line_total' => $item->unit_price === null ? null : $item->lineTotal(),
            'total' => $quote->total(),
            'priced' => $quote->isPriced(),
        ]);
    }

    public function destroyLine(QuoteRequest $quote, QuoteItem $item): JsonResponse
    {
        abort_unless($item->quote_request_id === $quote->id, 404);

        $item->delete();
        $quote->load('items');

        return response()->json([
            'total' => $quote->total(),
            'priced' => $quote->isPriced(),
        ]);
    }

    public function pdf(QuoteRequest $quote): Response|RedirectResponse
    {
        $quote->load('items');

        if (! $quote->isPriced()) {
            return redirect()->route('admin.quotes.edit', $quote)->withErrors(['pdf' => 'Add a unit price to every line before downloading the quotation.']);
        }

        try {
            return QuotationPdf::stream($quote);
        } catch (Throwable $exception) {
            report($exception);

            return redirect()->route('admin.quotes.edit', $quote)->withErrors(['pdf' => 'The PDF could not be created. Please try again.']);
        }
    }

    public function send(QuoteRequest $quote): RedirectResponse
    {
        $quote->load('items');

        if (! $quote->isPriced()) {
            return redirect()->route('admin.quotes.edit', $quote)->withErrors(['send' => 'Add a unit price to every line before sending the quotation.']);
        }

        if (blank($quote->valid_until)) {
            $quote->valid_until = now()->addDays(30);
        }

        Mail::to($quote->email, $quote->name)->send(new QuotationMail($quote));

        $quote->forceFill(['status' => 'quoted', 'quoted_at' => now()])->save();

        return redirect()->route('admin.quotes.edit', $quote)->with('status', 'Quotation '.$quote->reference.' sent to '.$quote->email.'.');
    }

    private function markOpened(QuoteRequest $quote): void
    {
        if ($quote->status === 'new') {
            $quote->update(['status' => 'in_review']);
        }
    }

    public function destroy(QuoteRequest $quote): RedirectResponse
    {
        $quote->delete();

        return redirect()->route('admin.quotes.index')->with('status', 'Quote request deleted.');
    }
}
