<?php

namespace App\Support;

use App\Models\Product;

class Catalog
{
    /** @return array<int, array> */
    public static function products(): array
    {
        return Product::active()->ordered()->get()->map->toCatalogArray()->all();
    }

    public static function find(string $slug): ?array
    {
        return Product::active()->where('slug', $slug)->first()?->toCatalogArray();
    }

    public static function findByName(?string $name): ?array
    {
        if (blank($name)) {
            return null;
        }

        return Product::active()->where('name', $name)->first()?->toCatalogArray();
    }

    public static function related(array $product): array
    {
        return Product::active()->ordered()
            ->where('category', $product['category'])
            ->where('slug', '!=', $product['slug'])
            ->get()->map->toCatalogArray()->all();
    }

    public static function filters(): array
    {
        return ['all' => 'All products'] + Product::categories();
    }
}
