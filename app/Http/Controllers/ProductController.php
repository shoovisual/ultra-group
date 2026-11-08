<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductView;
use App\Models\Setting;
use App\Support\Catalog;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Catalog::products();
        $counts = ['all' => count($products)];

        foreach ($products as $product) {
            $counts[$product['category']] = ($counts[$product['category']] ?? 0) + 1;
        }

        $phone = Setting::get('phone');

        return view('products', [
            'products' => $products,
            'filters' => Catalog::filters(),
            'counts' => $counts,
            'phone' => $phone,
            'phoneHref' => Setting::telHref($phone),
        ]);
    }

    public function show(string $product): View
    {
        $model = Product::active()->where('slug', $product)->first();
        abort_unless($model, 404);

        ProductView::record($model->id);

        $item = $model->toCatalogArray();
        $phone = Setting::get('phone');

        return view('product', [
            'product' => $item,
            'related' => Catalog::related($item),
            'categoryLabel' => Catalog::filters()[$item['category']] ?? $item['label'],
            'phone' => $phone,
            'phoneHref' => Setting::telHref($phone),
            'whatsappHref' => Setting::whatsappHref(
                Setting::get('whatsapp', $phone),
                "I'm interested in ".$item['name'],
            ),
        ]);
    }
}
