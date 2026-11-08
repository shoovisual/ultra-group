<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Solution extends Model
{
    protected $fillable = [
        'slug', 'number', 'title', 'eyebrow', 'heading', 'body', 'card_body', 'card_tags',
        'card_cta', 'items', 'cta_label', 'cta_url', 'image', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'card_tags' => 'array',
            'items' => 'array',
        ];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'solution';
        $slug = $base;
        $n = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }

    public function url(): string
    {
        return route('solutions').'#'.$this->slug;
    }

    public function ctaUrl(): string
    {
        $url = $this->cta_url ?: 'contact';

        if (str_starts_with($url, 'http') || str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return $url;
        }

        return route($url);
    }

    public function imageUrl(): string
    {
        return asset('images/home/'.($this->image ?: 'capability-ppe.jpg'));
    }
}
