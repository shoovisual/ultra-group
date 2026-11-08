<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuoteItem extends Model
{
    protected $fillable = ['product_id', 'product_name', 'variety', 'quantity', 'unit_price'];

    public function quoteRequest(): BelongsTo
    {
        return $this->belongsTo(QuoteRequest::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function label(): string
    {
        return $this->variety ? $this->product_name.' — '.$this->variety : $this->product_name;
    }

    public function lineTotal(): int
    {
        return (int) $this->quantity * (int) ($this->unit_price ?? 0);
    }
}
