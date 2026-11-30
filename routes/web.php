<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DashboardFeedController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\TableController;
use App\Http\Controllers\Admin\SettingController;

// Health check endpoint for Docker / Render deployment
Route::get('/health', function () {
    try {
        DB::connection()->getPdo();
        $dbStatus = 'connected';
    } catch (\Exception $e) {
        $dbStatus = 'disconnected';
    }

    return response()->json([
        'status'    => 'ok',
        'database'  => $dbStatus,
        'timestamp' => now()->toIso8601String(),
    ], $dbStatus === 'connected' ? 200 : 503);
})->name('health');

// Root → redirect ke menu (dengan table token jika ada)
Route::get('/', function () {
    return redirect()->route('menu', request()->only('table'));
})->name('home');

Route::get('/images/uploads/{filename}', function (string $filename) {
    $photo = DB::table('product_photos')->where('filename', $filename)->first();
    abort_unless($photo, 404);
    return response(base64_decode($photo->encoded), 200, [
        'Content-Type' => $photo->mime, 'Cache-Control' => 'public, max-age=31536000, immutable',
        'X-Content-Type-Options' => 'nosniff',
    ]);
})->where('filename', '[a-zA-Z0-9]+\.(jpg|jpeg|png|webp)');

Route::get('/catalog', [MenuController::class, 'catalog']);
Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::get('/menu/{slug}', [MenuController::class, 'show'])->name('product.show');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/{cartItem}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/{cartItem}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/cart/count', [CartController::class, 'count'])->name('cart.count');

Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/checkout/payment/{orderNumber}', [CheckoutController::class, 'payment'])->name('checkout.payment');
Route::get('/checkout/finish/{orderNumber}', [CheckoutController::class, 'finishPayment'])->name('checkout.finish');
Route::get('/checkout/simulate/{orderNumber}', [CheckoutController::class, 'simulatePayment'])->name('checkout.simulate');
Route::post('/midtrans/notification', [CheckoutController::class, 'notification'])->name('midtrans.notification');
Route::get('/checkout/success/{orderNumber}', [CheckoutController::class, 'success'])->name('checkout.success');

Route::get('/track-order', [CheckoutController::class, 'trackForm'])->name('track.form');
Route::post('/track-order', [CheckoutController::class, 'trackResult'])->name('track.result');

// Redirect public /qr-codes to admin table print
Route::get('/qr-codes', function () {
    return redirect()->route('admin.tables.print');
})->name('qr.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    // 1. Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/feed', DashboardFeedController::class)->name('feed');

    // 2. Pesanan
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // 3. Menu Produk
    Route::resource('products', ProductController::class)->except(['show']);

    // 4. Kategori
    Route::resource('categories', CategoryController::class)->except(['show']);

    // 5. QR Meja Dinamis
    Route::get('tables/print/qr', [TableController::class, 'printQr'])->name('tables.print');
    Route::resource('tables', TableController::class)->except(['show']);
    Route::patch('tables/{table}/toggle', [TableController::class, 'toggleStatus'])->name('tables.toggle');
    Route::post('tables/{table}/regenerate-token', [TableController::class, 'regenerateToken'])->name('tables.regenerate');

    // 6. Pengaturan
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
});
