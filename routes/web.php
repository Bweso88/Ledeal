<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ResourceController;
use App\Http\Controllers\Admin\SiteUpdateController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\InsightController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Root: redirect to the visitor's preferred language (French by default).
Route::get('/', function (Request $request) {
    $locale = $request->getPreferredLanguage(array_keys(config('agency.locales'))) ?? config('agency.default_locale');

    return redirect()->route('home', ['locale' => $locale]);
});

Route::get('sitemap.xml', SitemapController::class)->name('sitemap');
Route::get('robots.txt', fn () => response("User-agent: *\nDisallow: /admin\n\nSitemap: ".route('sitemap')."\n")->header('Content-Type', 'text/plain'));

// ── Public website, prefixed by locale: /fr/..., /en/... ──
Route::prefix('{locale}')
    ->where(['locale' => implode('|', array_keys(config('agency.locales')))])
    ->middleware('locale')
    ->group(function () {
        Route::get('/', [PageController::class, 'home'])->name('home');
        Route::get('services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('services/{division:slug}', [ServiceController::class, 'show'])->name('services.show');
        Route::get('ai-innovation', [PageController::class, 'ai'])->name('ai');
        Route::get('engineering', [PageController::class, 'engineering'])->name('engineering');
        Route::get('industries', [PageController::class, 'industries'])->name('industries');
        Route::get('portfolio', [PortfolioController::class, 'index'])->name('portfolio.index');
        Route::get('portfolio/{caseStudy:slug}', [PortfolioController::class, 'show'])->name('portfolio.show');
        Route::get('insights', [InsightController::class, 'index'])->name('insights.index');
        Route::get('insights/{article:slug}', [InsightController::class, 'show'])->name('insights.show');
        Route::get('about', [PageController::class, 'about'])->name('about');
        Route::get('contact', [ContactController::class, 'show'])->name('contact');
        Route::post('contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
    });

// ── Administration ──
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'create'])->name('login');
        Route::post('login', [AuthController::class, 'store'])->middleware('throttle:5,1');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [AuthController::class, 'destroy'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');
        Route::post('site-update', SiteUpdateController::class)->name('site-update');

        Route::controller(ResourceController::class)->prefix('{resource}')->where(['resource' => '[a-z-]+'])->group(function () {
            Route::get('/', 'index')->name('resources.index');
            Route::get('create', 'create')->name('resources.create');
            Route::post('/', 'store')->name('resources.store');
            Route::get('{id}/edit', 'edit')->whereNumber('id')->name('resources.edit');
            Route::put('{id}', 'update')->whereNumber('id')->name('resources.update');
            Route::delete('{id}', 'destroy')->whereNumber('id')->name('resources.destroy');
        });
    });
});
