<?php

use App\Http\Controllers\Admin\AdminReauthController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\ProductMillemController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PriceApiController;
use App\Http\Middleware\AdminSecurityHeaders;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::redirect('/hakkimizda', '/#hakkimizda');
Route::redirect('/iletisim', '/#sube');

Route::post('/iletisim', [ContactController::class, 'store'])->name('contact.store');

Route::get('/api/prices', [PriceApiController::class, 'index'])->name('api.prices');

Route::prefix('yonetici')
    ->middleware([AdminSecurityHeaders::class, 'admin.banned', 'admin.allowlist'])
    ->name('admin.')
    ->group(function () {
        Route::get('/giris', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/giris', [AdminAuthController::class, 'login'])
            ->middleware('throttle:8,1')
            ->name('login.attempt');

        Route::middleware(['admin', 'auth.session'])->group(function () {
            Route::get('/dogrula', [AdminReauthController::class, 'show'])->name('reauth');
            Route::post('/dogrula', [AdminReauthController::class, 'confirm'])
                ->middleware('throttle:8,1')
                ->name('reauth.attempt');

            Route::middleware('admin.sensitive')->group(function () {
                Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
            });

            Route::post('/cikis', [AdminAuthController::class, 'logout'])->name('logout');
            Route::post('/urunler/milyem', [ProductMillemController::class, 'update'])
                ->middleware('throttle:20,1')
                ->name('products.millem');
            Route::post('/urunler/maliyet', [ProductMillemController::class, 'updateCosts'])
                ->middleware('throttle:20,1')
                ->name('products.costs');
            Route::put('/urunler/{product}', [AdminProductController::class, 'update'])
                ->middleware('throttle:20,1')
                ->name('products.update');
        });
    });
