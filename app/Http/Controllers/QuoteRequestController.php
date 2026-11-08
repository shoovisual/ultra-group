<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\QuoteRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuoteRequestController extends Controller
{
    /** Product quote modal (JSON). */
    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'product' => ['required', 'string', 'exists:products,slug'],
            'name' => ['required', 'string', 'max:120'],
            'organization' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'quantities' => ['nullable', 'array'],
            'quantities.*' => ['nullable', 'integer', 'min:0', 'max:1000000'],
        ]);

        $product = Product::where('slug', $data['product'])->firstOrFail();
        $lines = [];

        if ($product->varieties) {
            foreach ($product->varieties as $variety) {
                $qty = (int) ($data['quantities'][$variety] ?? 0);

                if ($qty > 0) {
                    $lines[] = ['variety' => $variety, 'quantity' => $qty];
                }
            }
        } elseif (! empty($data['quantity'])) {
            $lines[] = ['variety' => null, 'quantity' => (int) $data['quantity']];
        }

        if ($lines === []) {
            return response()->json(['message' => 'Enter a quantity for at least one option.'], 422);
        }

        $quote = DB::transaction(function () use ($data, $product, $lines) {
            $quote = QuoteRequest::create([
                'source' => 'product',
                'name' => $data['name'],
                'organization' => $data['organization'],
                'email' => $data['email'],
                'interests' => ['ppe'],
                ...QuoteRequest::openingAttributes(),
            ]);

            foreach ($lines as $line) {
                $quote->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'variety' => $line['variety'],
                    'quantity' => $line['quantity'],
                    'unit_price' => $product->price,
                ]);
            }

            return $quote;
        });

        return response()->json(['ok' => true, 'reference' => $quote->reference]);
    }

    /** Homepage quotation form and contact enquiry form. */
    public function storeWebsite(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'organization' => ['nullable', 'string', 'max:160'],
            'company' => ['nullable', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'help' => ['nullable', 'array'],
            'help.*' => ['string', 'max:40'],
            'interest' => ['nullable', 'string', 'max:160'],
            'quantity' => ['nullable', 'string', 'max:120'],
            'location' => ['nullable', 'string', 'max:160'],
            'requirements' => ['nullable', 'string', 'max:5000'],
            'message' => ['nullable', 'string', 'max:5000'],
            'consent' => ['nullable'],
            'source' => ['nullable', 'in:website,contact'],
            'redirect' => ['nullable', 'string', 'max:200'],
        ]);

        $message = $data['requirements'] ?? $data['message'] ?? null;

        if (blank($message)) {
            return back()->withErrors(['requirements' => 'Tell us a little about what you need.'])->withInput();
        }

        $quote = QuoteRequest::create([
            'source' => $data['source'] ?? 'website',
            'name' => $data['name'],
            'organization' => $data['organization'] ?? $data['company'] ?? null,
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'interests' => array_values($data['help'] ?? []),
            'quantity_note' => $data['quantity'] ?? null,
            'location' => $data['location'] ?? null,
            'message' => $message,
            ...QuoteRequest::openingAttributes(),
        ]);

        if (filled($data['interest'] ?? null)) {
            $product = Product::where('name', $data['interest'])->first();
            $quantity = 1;

            if (preg_match('/\d{1,7}/', (string) ($data['quantity'] ?? ''), $matches)) {
                $quantity = max(1, (int) $matches[0]);
            }

            $quote->items()->create([
                'product_id' => $product?->id,
                'product_name' => $product?->name ?? $data['interest'],
                'quantity' => $quantity,
                'unit_price' => $product?->price,
            ]);
        }

        $target = $data['redirect'] ?? url()->previous();

        return redirect()->to($target)->with('quote_sent', $quote->reference);
    }
}
