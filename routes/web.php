<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\PasswordController as AdminPasswordController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ShippingRateController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerAuthController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PasswordController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\ProductDetailController;
use App\Http\Controllers\TrackOrderController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Storefront (pembeli)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/produk/{product}', [ProductDetailController::class, 'show'])->name('product.show');

Route::get('/info/{page}', [PageController::class, 'show'])
    ->where('page', 'tentang|faq|syarat-ketentuan|kebijakan-privasi')
    ->name('pages.show');

Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
Route::post('/keranjang', [CartController::class, 'store'])->name('cart.add');
Route::patch('/keranjang/{key}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/keranjang/{key}', [CartController::class, 'destroy'])->name('cart.remove');

Route::middleware(config('shop.require_login') ? 'auth' : [])->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->middleware('throttle:10,1')->name('checkout.store');
});

Route::get('/pesanan/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
Route::post('/pesanan/{order}/bukti', [CustomerOrderController::class, 'uploadProof'])
    ->middleware('throttle:10,1')->name('orders.proof');
Route::post('/pesanan/{order}/beli-lagi', [CustomerOrderController::class, 'reorder'])->name('orders.reorder');
Route::post('/pesanan/{order}/batal', [CustomerOrderController::class, 'cancel'])
    ->middleware('throttle:10,1')->name('orders.cancel');

Route::get('/lacak', [TrackOrderController::class, 'create'])->name('track.create');
Route::post('/lacak', [TrackOrderController::class, 'search'])
    ->middleware('throttle:10,1')->name('track.search');

/*
|--------------------------------------------------------------------------
| Akun pembeli
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [CustomerAuthController::class, 'showLogin'])->name('login');
    Route::post('/masuk', [CustomerAuthController::class, 'login'])
        ->middleware('throttle:10,1')->name('login.submit');
    Route::get('/daftar', [CustomerAuthController::class, 'showRegister'])->name('register');
    Route::post('/daftar', [CustomerAuthController::class, 'register'])
        ->middleware('throttle:10,1')->name('register.submit');

    Route::get('/lupa-password', [PasswordResetController::class, 'request'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'email'])
        ->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showReset'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])
        ->middleware('throttle:5,1')->name('password.update');
});

Route::post('/keluar', [CustomerAuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('akun')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'index'])->name('index');
    Route::put('/', [AccountController::class, 'update'])->name('update');
    Route::get('/pesanan', [AccountController::class, 'orders'])->name('orders');
    Route::post('/pesanan/klaim', [AccountController::class, 'claim'])
        ->middleware('throttle:10,1')->name('claim');
    Route::get('/password', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [AuthController::class, 'login'])
            ->middleware('throttle:10,1')->name('login.submit');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('password', [AdminPasswordController::class, 'edit'])->name('password.edit');
        Route::put('password', [AdminPasswordController::class, 'update'])->name('password.update');

        Route::resource('kategori', CategoryController::class)
            ->parameters(['kategori' => 'category'])
            ->except('show')
            ->names('categories');

        Route::resource('produk', ProductController::class)
            ->parameters(['produk' => 'product'])
            ->except('show')
            ->names('products');

        Route::resource('ongkir', ShippingRateController::class)
            ->only(['index', 'store', 'update', 'destroy'])
            ->parameters(['ongkir' => 'rate'])
            ->names('shipping');

        // "ekspor" harus di atas pesanan/{order}
        Route::get('pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('pesanan/ekspor', [AdminOrderController::class, 'export'])->name('orders.export');
        Route::get('pesanan/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::get('pesanan/{order}/bukti', [AdminOrderController::class, 'proof'])->name('orders.proof');
        Route::post('pesanan/{order}/verifikasi', [AdminOrderController::class, 'verify'])->name('orders.verify');
        Route::post('pesanan/{order}/tolak', [AdminOrderController::class, 'reject'])->name('orders.reject');
        Route::post('pesanan/{order}/kirim', [AdminOrderController::class, 'ship'])->name('orders.ship');
        Route::post('pesanan/{order}/selesai', [AdminOrderController::class, 'complete'])->name('orders.complete');
        Route::post('pesanan/{order}/batal', [AdminOrderController::class, 'cancel'])->name('orders.cancel');
        Route::post('pesanan/{order}/refund', [AdminOrderController::class, 'refunded'])->name('orders.refunded');

        Route::get('pelanggan', [AdminCustomerController::class, 'index'])->name('customers.index');
        Route::get('pelanggan/{customer}', [AdminCustomerController::class, 'show'])->name('customers.show');
    });
    
});