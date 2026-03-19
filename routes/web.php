<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Vendor\Auth\VendorAuthenticatedSessionController;
use App\Http\Controllers\Vendor\Auth\VendorRegisteredUserController;
use App\Http\Controllers\Vendor\VendorDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $blogs = \App\Models\Blog::where('is_published', true)->latest()->take(3)->get();
    $products = \App\Models\Product::latest()->take(3)->get();
    return view('welcome', compact('blogs', 'products'));
});

Route::get('/shop', [ShopController::class, 'index'])->name('shop.index');
Route::get('/shop/{product:slug}', [ShopController::class, 'show'])->name('shop.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
Route::post('/checkout/callback', [CheckoutController::class, 'callback'])->name('checkout.callback');
Route::post('/checkout/fail/{order}', [CheckoutController::class, 'fail'])->name('checkout.fail');
Route::get('/checkout/resume/{order}', [CheckoutController::class, 'resume'])->name('checkout.resume')->middleware('auth');

Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::prefix('vendor')->name('vendor.')->group(function () {
    Route::middleware('guest:vendor')->group(function () {
        Route::get('register', [VendorRegisteredUserController::class, 'create'])->name('register');
        Route::post('register', [VendorRegisteredUserController::class, 'store'])->name('register.store');

        Route::get('login', [VendorAuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('login', [VendorAuthenticatedSessionController::class, 'store'])->name('login.store');

        Route::get('forgot-password', [\App\Http\Controllers\Vendor\Auth\VendorPasswordResetLinkController::class, 'create'])->name('password.request');
        Route::post('forgot-password', [\App\Http\Controllers\Vendor\Auth\VendorPasswordResetLinkController::class, 'store'])->name('password.email');
        Route::get('reset-password/{token}', [\App\Http\Controllers\Vendor\Auth\VendorNewPasswordController::class, 'create'])->name('password.reset');
        Route::post('reset-password', [\App\Http\Controllers\Vendor\Auth\VendorNewPasswordController::class, 'store'])->name('password.store');
    });

    Route::middleware(['auth:vendor', 'role:vendor'])->group(function () {
        Route::get('dashboard', [VendorDashboardController::class, 'index'])->name('dashboard');
        Route::patch('orders/{order}/status', [VendorDashboardController::class, 'updateOrderStatus'])->name('orders.update-status');
        Route::post('logout', [VendorAuthenticatedSessionController::class, 'destroy'])->name('logout');
    });
});

Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');

// Residential
Route::get('/services/residential/garden-setup', [PageController::class, 'resSetup'])->name('services.res-setup');
Route::get('/services/residential/home-maintenance', [PageController::class, 'resMaintenance'])->name('services.res-maintenance');
Route::get('/services/residential/virtual-consultation', [PageController::class, 'resConsultation'])->name('services.res-consultation');

// Commercial
Route::get('/services/commercial/landscape-design', [PageController::class, 'comDesign'])->name('services.com-design');
Route::get('/services/commercial/landscape-maintenance', [PageController::class, 'comMaintenance'])->name('services.com-maintenance');

Route::get('/services/{slug}', [PageController::class, 'serviceShow'])->name('services.show');
Route::get('/blog', [PageController::class, 'blog'])->name('blog');
Route::get('/blog/{slug}', [PageController::class, 'blogShow'])->name('blog.show');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::get('/sitemap.xml', [App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
