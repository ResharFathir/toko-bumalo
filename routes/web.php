<?php

use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\HomeSlideController as AdminHomeSlideController;
use App\Http\Controllers\Admin\OperationsController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\StockAlertController as AdminStockAlertController;
use App\Http\Controllers\Admin\VoucherController as AdminVoucherController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductComparisonController;
use App\Http\Controllers\ProductDetailController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecoveryController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\StockAlertController;
use App\Http\Controllers\WishlistController;
use Illuminate\Support\Facades\Route;

Route::post('/payments/midtrans/notification', [PaymentController::class, 'notification'])->middleware('throttle:60,1')->name('payments.notification');
Route::middleware(['auth', 'throttle:12,1'])->group(function () {
    Route::post('/orders/{order}/pay', [PaymentController::class, 'start'])->name('payments.start');
    Route::post('/orders/{order}/check', [PaymentController::class, 'check'])->name('payments.check');
});

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/about', function () {
    return view('bumalo.about');
})->name('about');

Route::get('/contact', function () {
    return view('bumalo.contact');
})->name('contact');

Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:10,1')->name('contact.store');
Route::post('/newsletter', [NewsletterController::class, 'store'])->middleware('throttle:10,1')->name('newsletter.store');

Route::get('/brand/{brand}', [CatalogController::class, 'brand'])->name('brand.show');
Route::get('/cari', [CatalogController::class, 'suggestions'])->middleware('throttle:90,1')->name('suggestions');
Route::get('/products', [CatalogController::class, 'index'])->name('products');
Route::get('/products/{product}/preview', [ProductDetailController::class, 'preview'])->name('products.preview');
Route::get('/products/{product}', [ProductDetailController::class, 'show'])->name('products.show');
Route::get('/compare', [ProductComparisonController::class, 'index'])->name('comparison.index');
Route::post('/compare/{product}', [ProductComparisonController::class, 'store'])->name('comparison.store');
Route::delete('/compare/{product}', [ProductComparisonController::class, 'destroy'])->name('comparison.destroy');
Route::delete('/compare', [ProductComparisonController::class, 'clear'])->name('comparison.clear');
Route::post('/products/{product}/stock-alerts', [StockAlertController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('stock-alerts.store');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/items', [CartController::class, 'store'])->name('cart.items.store');
Route::patch('/cart/items', [CartController::class, 'update'])->name('cart.items.update');
Route::delete('/cart/items', [CartController::class, 'destroy'])->name('cart.items.destroy');
Route::post('/cart/voucher', [CartController::class, 'applyVoucher'])->name('cart.voucher.apply');
Route::delete('/cart/voucher', [CartController::class, 'removeVoucher'])->name('cart.voucher.remove');

Route::middleware('auth')->group(function () {
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    Route::get('/orders', [CustomerOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [CustomerOrderController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order}/payment-proof', [CustomerOrderController::class, 'uploadPaymentProof'])->name('orders.payment-proof');
    Route::post('/orders/{order}/cancel', [CustomerOrderController::class, 'cancel'])->name('orders.cancel');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'customerLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'customerLogin'])->middleware('throttle:10,1')->name('login.store');
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.store');
    Route::get('/admin/login', [AuthController::class, 'adminLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->middleware('throttle:5,1')->name('admin.login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::get('/banners', [BannerController::class, 'index'])->name('banners.index');
    Route::post('/banners/{banner?}', [BannerController::class, 'save'])->whereNumber('banner')->name('banners.save');
    Route::delete('/banners/{banner}', [BannerController::class, 'destroy'])->whereNumber('banner')->name('banners.destroy');
    Route::post('/products/assign-sport', [AdminProductController::class, 'assignSport'])->name('products.assign-sport');
    Route::post('/photos', [AdminProductController::class, 'photos'])->name('products.photos');
    Route::resource('products', AdminProductController::class)->except('show');
    Route::resource('home-slides', AdminHomeSlideController::class)->except('show');
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::get('/stock-alerts', [AdminStockAlertController::class, 'index'])->name('stock-alerts.index');
    Route::patch('/stock-alerts/{stockAlert}/handle', [AdminStockAlertController::class, 'handle'])->name('stock-alerts.handle');
    Route::get('/vouchers', [AdminVoucherController::class, 'index'])->name('vouchers.index');
    Route::post('/vouchers', [AdminVoucherController::class, 'store'])->name('vouchers.store');
    Route::patch('/vouchers/{voucher}/toggle', [AdminVoucherController::class, 'toggle'])->name('vouchers.toggle');
    Route::delete('/vouchers/{voucher}', [AdminVoucherController::class, 'destroy'])->name('vouchers.destroy');
    Route::get('/messages', [AdminContactMessageController::class, 'index'])->name('messages.index');
    Route::patch('/messages/{message}/read', [AdminContactMessageController::class, 'markRead'])->name('messages.read');
    Route::delete('/messages/{message}', [AdminContactMessageController::class, 'destroy'])->name('messages.destroy');
});

Route::get('/men', function () {
    return redirect()->route('products', ['category' => 'Pria']);
})->name('men');

Route::get('/women', function () {
    return redirect()->route('products', ['category' => 'Wanita']);
})->name('women');

Route::get('/kids', function () {
    return redirect()->route('products', ['category' => 'Anak-anak']);
})->name('kids');

Route::get('/accessories', function () {
    return redirect()->route('products');
})->name('accessories');

Route::get('/product-detail', function () {
    return redirect()->route('products');
})->name('product.detail');

Route::view('/bantuan', 'bumalo.help')->name('help');
Route::get('/promo', [MemberController::class, 'promo'])->name('promo');
Route::middleware('auth')->group(function () {
    Route::get('/akun', [MemberController::class, 'account'])->name('account');
    Route::post('/alamat', [MemberController::class, 'address'])->name('address');
    Route::delete('/alamat/{id}', [MemberController::class, 'remove'])->name('address.remove');
    Route::get('/orders/{order}/proof', [MemberController::class, 'proof'])->name('proof');
    Route::get('/orders/{order}/invoice', [MemberController::class, 'invoice'])->name('invoice');
    Route::post('/orders/{order}/action', [MemberController::class, 'action'])->name('member.action');
});
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('operasional/{page}', [OperationsController::class, 'index'])->name('ops');
    Route::post('pengaturan', [OperationsController::class, 'settings'])->name('settings');
    Route::post('pelanggan/{user}', [OperationsController::class, 'block'])->name('block');
    Route::post('pesanan/{order}', [OperationsController::class, 'resolve'])->name('resolve');
    Route::delete('ulasan/{review}', [OperationsController::class, 'moderate'])->name('moderate');
    Route::post('katalog', [OperationsController::class, 'rename'])->name('rename');
});

Route::post('/admin/pemulihan/{user}', [RecoveryController::class, 'issue'])->middleware(['auth', 'admin', 'throttle:10,1'])->name('admin.recovery');
Route::post('/pemulihan/email', [RecoveryController::class, 'email'])->middleware('throttle:5,1')->name('recovery.email');
Route::view('/pemulihan/{token}', 'auth.recovery')->name('password.reset');
Route::view('/pemulihan', 'auth.recovery')->name('recovery');
Route::post('/pemulihan', [RecoveryController::class, 'reset'])->middleware('throttle:6,1')->name('recovery.reset');
