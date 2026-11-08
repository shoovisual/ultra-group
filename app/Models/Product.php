<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Product extends Model
{
    protected $fillable = [
        'name', 'slug', 'sku', 'category', 'label', 'price', 'image', 'blurb', 'summary',
        'details', 'varieties', 'ratings', 'reviews', 'recommend', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'details' => 'array',
            'varieties' => 'array',
            'is_active' => 'boolean',
            'price' => 'integer',
        ];
    }

    public static function categories(): array
    {
        return [
            'footwear' => 'Footwear',
            'head-eye' => 'Head & Eye Protection',
            'hand' => 'Hand Protection',
            'respiratory-hearing' => 'Respiratory & Hearing',
            'workwear' => 'Workwear & Rainwear',
        ];
    }

    public static function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'product';
        $slug = $base;
        $n = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }

    public function views(): HasMany
    {
        return $this->hasMany(ProductView::class);
    }

    public function quoteItems(): HasMany
    {
        return $this->hasMany(QuoteItem::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function imageUrl(): string
    {
        return asset('images/products/'.($this->image ?: 'blue-helmet.jpg'));
    }

    /** Shape used by the public Blade views. */
    public function toCatalogArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku ?: 'US-000',
            'category' => $this->category,
            'label' => $this->label,
            'price' => (int) $this->price,
            'image' => $this->image ?: 'blue-helmet.jpg',
            'blurb' => (string) $this->blurb,
            'summary' => (string) ($this->summary ?: $this->blurb),
            'details' => array_values(array_filter($this->details ?? [])),
            'varieties' => array_values(array_filter($this->varieties ?? [])),
            'score' => 5,
            'ratings' => (int) $this->ratings,
            'reviews' => (int) $this->reviews,
            'recommend' => (int) $this->recommend,
        ];
    }
}
