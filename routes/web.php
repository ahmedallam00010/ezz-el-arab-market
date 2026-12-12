<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerReturnController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockMovementController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\PurchaseReturnController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\StoreSettingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Store\StorefrontController;
use App\Http\Controllers\Store\CustomerAccountController;
use App\Http\Controllers\DeliveryZoneController;
use App\Http\Controllers\AppearanceController;


Route::get('/register', [CustomerAccountController::class, 'register'])->middleware('storefront.open')->name('store.register.form');
Route::post('/register', [CustomerAccountController::class, 'store'])->middleware('storefront.open')->name('store.register');
Route::get('/customer-login', [CustomerAccountController::class, 'loginForm'])->middleware('storefront.open')->name('store.login.form');
Route::post('/customer-login', [CustomerAccountController::class, 'login'])->middleware(['storefront.open', 'throttle:10,1'])->name('store.login');
Route::post('/customer-logout', [CustomerAccountController::class, 'logout'])->name('store.logout');
Route::middleware(['customer.session', 'storefront.open'])->group(function(){
 Route::get('/my-account', [CustomerAccountController::class, 'profile'])->name('store.profile');
 Route::put('/my-account', [CustomerAccountController::class, 'update'])->name('store.profile.update');
});

// واجهة المتجر العامة للزبائن
Route::middleware('storefront.open')->group(function () {
    Route::get('/', [StorefrontController::class, 'index'])->name('store.home');
    Route::get('/store/products/{product}', [StorefrontController::class, 'product'])->name('store.product');
    Route::get('/cart', [StorefrontController::class, 'cart'])->name('store.cart');
    Route::post('/cart', [StorefrontController::class, 'addToCart'])->name('store.cart.add');
    Route::put('/cart', [StorefrontController::class, 'updateCart'])->name('store.cart.update');
    Route::delete('/cart/{variant}', [StorefrontController::class, 'removeFromCart'])->name('store.cart.remove');
    Route::get('/checkout', [StorefrontController::class, 'checkout'])->name('store.checkout');
    Route::post('/checkout', [StorefrontController::class, 'placeOrder'])->middleware('throttle:10,1')->name('store.checkout.place');
    Route::get('/order/{sale}/success', [StorefrontController::class, 'orderSuccess'])->name('store.order.success');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

    Route::middleware('auth')->group(function () {
    Route::get('/delivery-zones', [DeliveryZoneController::class, 'index'])->name('delivery-zones.index');
    Route::post('/delivery-zones', [DeliveryZoneController::class, 'store'])->name('delivery-zones.store');
    Route::put('/delivery-zones/{deliveryZone}', [DeliveryZoneController::class, 'update'])->name('delivery-zones.update');
    Route::delete('/delivery-zones/{deliveryZone}', [DeliveryZoneController::class, 'destroy'])->name('delivery-zones.destroy');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::patch('/categories/{category}/toggle', [CategoryController::class, 'toggleStatus'])->name('categories.toggle');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    Route::patch('/products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');
    Route::get('/products/{product}/variants/create', [ProductController::class, 'createVariant'])->name('products.variants.create');
    Route::post('/products/{product}/variants', [ProductController::class, 'storeVariant'])->name('products.variants.store');
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
    Route::get('/stock-movements', [StockMovementController::class, 'index'])->name('stock-movements.index');
    Route::get('/stock-movements/create', [StockMovementController::class, 'create'])->name('stock-movements.create');
    Route::post('/stock-movements', [StockMovementController::class, 'store'])->name('stock-movements.store');
    Route::get('/stock-movements/out', [StockMovementController::class, 'createOut'])->name('stock-movements.out.create');
    Route::post('/stock-movements/out', [StockMovementController::class, 'storeOut'])->name('stock-movements.out.store');
    Route::get('/suppliers', [SupplierController::class, 'index'])->name('suppliers.index');
    Route::get('/suppliers/create', [SupplierController::class, 'create'])->name('suppliers.create');
    Route::get('/suppliers/{supplier}', [SupplierController::class, 'show'])->name('suppliers.show');
    Route::post('/suppliers', [SupplierController::class, 'store'])->name('suppliers.store');
    Route::get('/suppliers/{supplier}/edit', [SupplierController::class, 'edit'])->name('suppliers.edit');
    Route::put('/suppliers/{supplier}', [SupplierController::class, 'update'])->name('suppliers.update');
    Route::delete('/suppliers/{supplier}', [SupplierController::class, 'destroy'])->name('suppliers.destroy');
    Route::patch('/suppliers/{supplier}/toggle-status', [SupplierController::class, 'toggleStatus'])->name('suppliers.toggle-status');
    Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');
    Route::get('/purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
    Route::post('/purchases', [PurchaseController::class, 'store'])->name('purchases.store');
    Route::get('/purchases/{purchase}', [PurchaseController::class, 'show'])->name('purchases.show');
    Route::delete('/purchases/{purchase}', [PurchaseController::class, 'destroy'])->name('purchases.destroy');
    Route::post('/purchases/{purchase}/payments', [PurchaseController::class, 'storePayment'])->name('purchases.payments.store');
    Route::get('/purchases/{purchase}/returns/create', [PurchaseReturnController::class, 'create'])->name('purchase-returns.create');
    Route::post('/purchases/{purchase}/returns', [PurchaseReturnController::class, 'store'])->name('purchase-returns.store');
    Route::get('/purchase-returns', [PurchaseReturnController::class, 'index'])->name('purchase-returns.index');
    Route::get('/purchase-returns/{purchaseReturn}/edit', [PurchaseReturnController::class, 'edit'])->name('purchase-returns.edit');
    Route::put('/purchase-returns/{purchaseReturn}', [PurchaseReturnController::class, 'update'])->name('purchase-returns.update');
    Route::delete('/purchase-returns/{purchaseReturn}', [PurchaseReturnController::class, 'destroy'])->name('purchase-returns.destroy');

    Route::get('/dashboard/order-notifications', [SaleController::class, 'notifications'])->name('dashboard.order-notifications');
    Route::get('/low-stock', [ProductController::class, 'lowStock'])->name('products.low-stock');
    Route::get('/sales', [SaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/create', [SaleController::class, 'create'])->name('sales.create');
    Route::post('/sales', [SaleController::class, 'store'])->name('sales.store');
    Route::get('/sales/{sale}', [SaleController::class, 'show'])->name('sales.show');
    Route::patch('/sales/{sale}/status', [SaleController::class, 'updateStatus'])->name('sales.status');
    Route::get('/sales/{sale}/returns/create', [CustomerReturnController::class, 'create'])->name('customer-returns.create');
    Route::post('/sales/{sale}/returns', [CustomerReturnController::class, 'store'])->name('customer-returns.store');
    Route::get('/customer-returns', [CustomerReturnController::class, 'index'])->name('customer-returns.index');
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    Route::put('/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    Route::post('/customers/{customer}/payments', [CustomerController::class, 'payment'])->name('customers.payment');
    Route::patch('/customers/{customer}/toggle', [CustomerController::class, 'toggle'])->name('customers.toggle');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');
    Route::get('/settings', [StoreSettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [StoreSettingController::class, 'update'])->name('settings.update');
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    Route::middleware('appearance.access')->group(function () {
        Route::get('/appearance', [AppearanceController::class, 'edit'])->name('appearance.edit');
        Route::put('/appearance', [AppearanceController::class, 'update'])->name('appearance.update');
        Route::patch('/appearance/users/{user}/toggle', [AppearanceController::class, 'toggleUser'])->name('appearance.users.toggle');
    });

});


// تقديم صور التخزين العام من Laravel حتى إذا لم يكن رابط public/storage موجوداً.
Route::get('/media/{path}', function (string $path) {
    $normalizedPath = str_replace('\\', '/', $path);
    $segments = explode('/', $normalizedPath);

    if ($normalizedPath === '' || in_array('..', $segments, true) || in_array('.', $segments, true)) {
        abort(404);
    }

    $disk = \Illuminate\Support\Facades\Storage::disk('public');
    if (!$disk->exists($normalizedPath) || $disk->mimeType($normalizedPath) === null) {
        abort(404);
    }

    return response()->file($disk->path($normalizedPath), [
        'Cache-Control' => 'public, max-age=86400',
        'X-Content-Type-Options' => 'nosniff',
    ]);
})->where('path', '.*')->name('media.public');
