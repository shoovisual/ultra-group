<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\QuoteController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SolutionController as AdminSolutionController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SolutionController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\QuoteRequestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MigrationController;
use App\Http\Controllers\MigrateFreshController;
use App\Http\Controllers\DbSeedController;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/solutions', [SolutionController::class, 'index'])->name('solutions');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::get('/news', [ArticleController::class, 'index'])->name('news');
Route::get('/news/{article}', [ArticleController::class, 'show'])->name('news.show');
Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('product');

Route::post('/quote-requests/product', [QuoteRequestController::class, 'storeProduct'])->name('quote-requests.product');
Route::post('/quote-requests', [QuoteRequestController::class, 'storeWebsite'])->name('quote-requests.store');
Route::get('/quotations/{quote}/pdf', [QuotationController::class, 'pdf'])->name('quotation.pdf')->middleware('signed');
Route::get('/quotations/{quote}', [QuotationController::class, 'show'])->name('quotation.show')->middleware('signed');

// Migration and Seed route
Route::get('/migrate', [MigrationController::class, 'migrate']);
Route::get('/migrate-fresh', [MigrateFreshController::class, 'freshMigrateAndSeed']);
Route::get('/db-seed', [DbSeedController::class, 'seed']);

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'create'])->name('login');
        Route::post('login', [AuthController::class, 'store'])->name('login.store');
    });

    Route::middleware('auth')->group(function () {
        Route::post('logout', [AuthController::class, 'destroy'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('products', AdminProductController::class);

        Route::get('solutions', [AdminSolutionController::class, 'index'])->name('solutions.index');
        Route::get('solutions/create', [AdminSolutionController::class, 'create'])->name('solutions.create');
        Route::post('solutions', [AdminSolutionController::class, 'store'])->name('solutions.store');
        Route::get('solutions/{solution}', [AdminSolutionController::class, 'edit'])->name('solutions.edit');
        Route::put('solutions/{solution}', [AdminSolutionController::class, 'update'])->name('solutions.update');

        Route::get('articles', [AdminArticleController::class, 'index'])->name('articles.index');
        Route::get('articles/create', [AdminArticleController::class, 'create'])->name('articles.create');
        Route::post('articles', [AdminArticleController::class, 'store'])->name('articles.store');
        Route::get('articles/{article}/edit', [AdminArticleController::class, 'edit'])->name('articles.edit');
        Route::put('articles/{article}', [AdminArticleController::class, 'update'])->name('articles.update');
        Route::delete('articles/{article}', [AdminArticleController::class, 'destroy'])->name('articles.destroy');

        Route::get('contact', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('contact', [SettingController::class, 'update'])->name('settings.update');

        Route::get('quotes', [QuoteController::class, 'index'])->name('quotes.index');
        Route::get('quotes/{quote}/pdf', [QuoteController::class, 'pdf'])->name('quotes.pdf');
        Route::post('quotes/{quote}/lines', [QuoteController::class, 'storeLine'])->name('quotes.lines.store');
        Route::patch('quotes/{quote}/lines/{item}', [QuoteController::class, 'updateLine'])->name('quotes.lines.update');
        Route::delete('quotes/{quote}/lines/{item}', [QuoteController::class, 'destroyLine'])->name('quotes.lines.destroy');
        Route::get('quotes/{quote}/edit', [QuoteController::class, 'edit'])->name('quotes.edit');
        Route::post('quotes/{quote}/reject', [QuoteController::class, 'reject'])->name('quotes.reject');
        Route::get('quotes/{quote}', [QuoteController::class, 'show'])->name('quotes.show');
        Route::put('quotes/{quote}', [QuoteController::class, 'update'])->name('quotes.update');
        Route::post('quotes/{quote}/send', [QuoteController::class, 'send'])->name('quotes.send');
        Route::delete('quotes/{quote}', [QuoteController::class, 'destroy'])->name('quotes.destroy');
    });
});
