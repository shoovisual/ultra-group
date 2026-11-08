<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductView;
use App\Models\QuoteItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::ordered()
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->q.'%'))
            ->when($request->filled('category'), fn ($q) => $q->where('category', $request->category))
            ->paginate(20)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Product::categories(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true, 'price' => 0]),
            'categories' => Product::categories(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['slug'] = Product::uniqueSlug($data['name']);
        $data['sort_order'] = (Product::max('sort_order') ?? 0) + 1;
        $data['image'] = $this->storeImage($request, $data['slug']) ?? 'blue-helmet.jpg';

        $product = Product::create($data);

        return redirect()->route('admin.products.show', $product)->with('status', 'Product created.');
    }

    public function show(Product $product): View
    {
        $from = now()->subDays(29)->toDateString();
        $chartFrom = now()->subDays(13)->toDateString();

        $daily = ProductView::query()
            ->where('product_id', $product->id)
            ->whereDate('viewed_on', '>=', $chartFrom)
            ->get()
            ->mapWithKeys(fn (ProductView $view) => [$view->viewed_on->toDateString() => (int) $view->views]);

        $days = collect(range(13, 0))->map(function (int $ago) use ($daily) {
            $date = now()->subDays($ago)->startOfDay();

            return [
                'label' => $date->format('j M'),
                'views' => (int) ($daily[$date->toDateString()] ?? 0),
            ];
        });

        $peak = max(1, $days->max('views'));
        $days = $days->map(fn (array $day) => $day + [
            'height' => $day['views'] === 0 ? 0 : max(8, (int) round($day['views'] / $peak * 100)),
        ]);

        $lines = QuoteItem::query()
            ->where('product_id', $product->id)
            ->with('quoteRequest')
            ->get();

        $orders = $lines
            ->groupBy('quote_request_id')
            ->map(function (Collection $group) {
                $quote = $group->first()->quoteRequest;

                return [
                    'quote' => $quote,
                    'quantity' => (int) $group->sum('quantity'),
                    'value' => (int) $group->sum(fn (QuoteItem $item) => $item->lineTotal()),
                    'priced' => $group->every(fn (QuoteItem $item) => $item->unit_price !== null),
                    'varieties' => $group->pluck('variety')->filter()->unique()->values(),
                ];
            })
            ->sortByDesc(fn (array $order) => $order['quote']?->created_at)
            ->values();

        $byStatus = $orders->groupBy(fn (array $order) => $order['quote']?->status ?? 'new')
            ->map(fn (Collection $group) => [
                'quotations' => $group->count(),
                'quantity' => (int) $group->sum('quantity'),
                'value' => (int) $group->sum('value'),
            ]);

        $byVariety = $lines->groupBy(fn (QuoteItem $item) => $item->variety ?: 'Standard')
            ->map(fn (Collection $group) => [
                'quantity' => (int) $group->sum('quantity'),
                'quotations' => $group->pluck('quote_request_id')->unique()->count(),
            ])
            ->sortByDesc('quantity');

        $relatedIds = Product::query()
            ->where('category', $product->category)
            ->whereKeyNot($product->id)
            ->ordered()
            ->pluck('id');

        $relatedViews = ProductView::query()
            ->whereIn('product_id', $relatedIds)
            ->whereDate('viewed_on', '>=', $from)
            ->groupBy('product_id')
            ->select('product_id', DB::raw('sum(views) as views'))
            ->pluck('views', 'product_id');

        $relatedOrders = QuoteItem::query()
            ->whereIn('product_id', $relatedIds)
            ->groupBy('product_id')
            ->select('product_id', DB::raw('count(distinct quote_request_id) as quotations'), DB::raw('sum(quantity) as units'))
            ->get()
            ->keyBy('product_id');

        $related = Product::query()->whereIn('id', $relatedIds)->ordered()->get();

        return view('admin.products.show', [
            'product' => $product,
            'categories' => Product::categories(),
            'days' => $days,
            'viewsTotal' => (int) $product->views()->sum('views'),
            'views30' => (int) $product->views()->whereDate('viewed_on', '>=', $from)->sum('views'),
            'orders' => $orders,
            'byStatus' => $byStatus,
            'byVariety' => $byVariety,
            'units' => (int) $orders->sum('quantity'),
            'value' => (int) $orders->sum('value'),
            'related' => $related,
            'relatedViews' => $relatedViews,
            'relatedOrders' => $relatedOrders,
        ]);
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Product::categories(),
        ]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request);

        if ($data['name'] !== $product->name) {
            $data['slug'] = Product::uniqueSlug($data['name'], $product->id);
        }

        if ($image = $this->storeImage($request, $data['slug'] ?? $product->slug)) {
            $data['image'] = $image;
        }

        $product->update($data);

        return redirect()->route('admin.products.edit', $product)->with('status', 'Product saved.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'Product deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'sku' => ['nullable', 'string', 'max:40'],
            'category' => ['required', 'in:'.implode(',', array_keys(Product::categories()))],
            'label' => ['required', 'string', 'max:60'],
            'price' => ['required', 'integer', 'min:0'],
            'blurb' => ['nullable', 'string', 'max:200'],
            'summary' => ['nullable', 'string', 'max:2000'],
            'details' => ['nullable', 'string', 'max:2000'],
            'varieties' => ['nullable', 'string', 'max:500'],
            'ratings' => ['nullable', 'integer', 'min:0'],
            'reviews' => ['nullable', 'integer', 'min:0'],
            'recommend' => ['nullable', 'integer', 'min:0', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        $data['details'] = $this->lines($data['details'] ?? '');
        $data['varieties'] = $this->lines($data['varieties'] ?? '');
        $data['is_active'] = $request->boolean('is_active');
        $data['ratings'] = (int) ($data['ratings'] ?? 0);
        $data['reviews'] = (int) ($data['reviews'] ?? 0);
        $data['recommend'] = (int) ($data['recommend'] ?? 0);
        unset($data['image_file']);

        return $data;
    }

    private function lines(string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $text))));
    }

    private function storeImage(Request $request, string $slug): ?string
    {
        if (! $request->hasFile('image_file')) {
            return null;
        }

        $file = $request->file('image_file');
        $name = $slug.'-'.Str::lower(Str::random(6)).'.'.$file->getClientOriginalExtension();
        $file->move(public_path('images/products'), $name);

        return $name;
    }
}
