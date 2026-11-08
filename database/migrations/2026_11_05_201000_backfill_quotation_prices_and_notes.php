<?php

use App\Models\QuoteRequest;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('
            update quote_items
            set unit_price = (select price from products where products.id = quote_items.product_id)
            where unit_price is null
              and product_id is not null
              and exists (select 1 from products where products.id = quote_items.product_id)
        ');

        QuoteRequest::with('items')->whereNotNull('quantity_note')->each(function (QuoteRequest $quote) {
            if ($quote->items->count() !== 1) {
                return;
            }

            $item = $quote->items->first();

            if ((int) $item->quantity !== 1 || ! preg_match('/\d{1,7}/', (string) $quote->quantity_note, $matches)) {
                return;
            }

            $item->update(['quantity' => max(1, (int) $matches[0])]);
        });

        DB::table('quote_requests')->where(function ($query) {
            $query->whereNull('admin_notes')->orWhere('admin_notes', '');
        })->update(['admin_notes' => QuoteRequest::DEFAULT_NOTES]);

        DB::table('quote_requests')->whereNull('valid_until')->update([
            'valid_until' => now()->addDays(30)->toDateString(),
        ]);
    }

    public function down(): void
    {
        // Prices, quantities and notes already issued to the team are left in place.
    }
};
