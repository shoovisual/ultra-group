<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Article extends Model
{
    public const CATEGORIES = [
        'News' => 'News',
        'Article' => 'Article',
    ];

    protected $fillable = [
        'slug', 'title', 'category', 'excerpt', 'body', 'image', 'published_at', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'is_published' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->whereNotNull('published_at')->whereDate('published_at', '<=', now());
    }

    public function scopeLatestPublished(Builder $query): Builder
    {
        return $query->orderByDesc('published_at')->orderByDesc('id');
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'article';
        $slug = $base;
        $n = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }

    public function imageUrl(): string
    {
        return asset($this->image ?: 'images/home/capability-ppe.jpg');
    }

    /** @return array<int, string> */
    public function paragraphs(): array
    {
        $body = trim((string) $this->body);

        if ($body === '') {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split("/\r\n\r\n|\n\n|\r\r/", $body))));
    }
}
