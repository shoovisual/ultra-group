<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\QuoteRequest;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $counts = QuoteRequest::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.dashboard', [
            'counts' => $counts,
            'quotes' => QuoteRequest::with('items')->latest()->take(8)->get(),
            'productCount' => Product::count(),
            'activeProductCount' => Product::active()->count(),
        ]);
    }
}
