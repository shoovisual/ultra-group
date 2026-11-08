<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuoteRequest extends Model
{
    public const STATUSES = [
        'new' => 'New',
        'in_review' => 'In review',
        'quoted' => 'Quoted',
        'accepted' => 'Accepted',
        'declined' => 'Declined',
    ];

    public const DEFAULT_NOTES = 'Delivery within 5 working days to Dar es Salaam. Prices exclude VAT. 50% deposit on order.';

    protected $fillable = [
        'reference', 'source', 'status', 'name', 'organization', 'email', 'phone', 'interests',
        'quantity_note', 'location', 'message', 'admin_notes', 'valid_until', 'quoted_at',
    ];

    protected function casts(): array
    {
        return [
            'interests' => 'array',
            'valid_until' => 'date',
            'quoted_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::created(function (QuoteRequest $quote) {
            if (blank($quote->reference)) {
                $quote->forceFill(['reference' => sprintf('Q-%s-%04d', now()->format('Y'), $quote->id)])->saveQuietly();
            }
        });
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuoteItem::class);
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    public function isPriced(): bool
    {
        return $this->items->isNotEmpty() && $this->items->every(fn (QuoteItem $item) => $item->unit_price !== null);
    }

    public function total(): int
    {
        return (int) $this->items->sum(fn (QuoteItem $item) => $item->lineTotal());
    }

    /** Notes and validity applied to a quotation when it arrives. */
    public static function openingAttributes(): array
    {
        return [
            'admin_notes' => self::DEFAULT_NOTES,
            'valid_until' => now()->addDays(30)->toDateString(),
        ];
    }

    public function sourceLabel(): string
    {
        return match ($this->source) {
            'product' => 'Product page',
            'contact' => 'Contact form',
            default => 'Website form',
        };
    }
}
