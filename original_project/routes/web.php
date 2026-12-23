<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\InspectionController;
use App\Http\Controllers\TradeInController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminInspectionController;
use App\Http\Controllers\Admin\AdminTradeInController;
use App\Http\Middleware\AdminMiddleware;

/*
|--------------------------------------------------------------------------
| Public & Customer Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/san-pham', [ProductController::class, 'sanpham'])->name('products.index');
Route::get('/tim-kiem-nhanh', [ProductController::class, 'liveSearch'])->name('products.live_search');
Route::get('/san-pham/{slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/chi-tiet-san-pham', function() {
    $first = \App\Models\Product::first();
    return $first ? redirect()->route('products.show', $first->slug) : redirect()->route('products.index');
});

// Giỏ hàng
Route::get('/gio-hang', [CartController::class, 'index'])->name('cart.index');
Route::post('/gio-hang/them/{id}', [CartController::class, 'add'])->name('cart.add');
Route::post('/gio-hang/cap-nhat', [CartController::class, 'update'])->name('cart.update');
Route::post('/gio-hang/xoa/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::post('/gio-hang/xoa-tat-ca', [CartController::class, 'clear'])->name('cart.clear');
Route::post('/gio-hang/ap-dung-ma', [CartController::class, 'applyCoupon'])->name('cart.coupon.apply');
Route::post('/gio-hang/huy-ma', [CartController::class, 'removeCoupon'])->name('cart.coupon.remove');
Route::post('/gio-hang/chon-thanh-toan', [CartController::class, 'selectPaymentMethod'])->name('cart.select_payment');

// Thanh toán & Đặt hàng
Route::get('/thanh-toan', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/thanh-toan', [CheckoutController::class, 'process'])->name('checkout.process');
Route::get('/thanh-toan/thanh-cong/{orderCode}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::post('/thanh-toan/xac-nhan-qr', [CheckoutController::class, 'simulateQrPayment'])->name('checkout.simulate_qr');
Route::post('/don-hang/{orderCode}/huy', [CheckoutController::class, 'cancelOrder'])->name('orders.cancel');

// Quy trình 5 bước kiểm định QC55
Route::get('/kiem-dinh', [InspectionController::class, 'index'])->name('inspection.index');

// Chương trình Thu cũ đổi mới (Trade-in)
Route::get('/thu-cu-doi-moi', [TradeInController::class, 'index'])->name('tradein.index');
Route::post('/thu-cu-doi-moi', [TradeInController::class, 'store'])->name('tradein.store');

// Bài viết & Cẩm nang công thái học
Route::get('/bai-viet', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/bai-viet/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/chi-tiet-bai-viet', function() {
    $first = \App\Models\Article::first();
    return $first ? redirect()->route('articles.show', $first->slug) : redirect()->route('articles.index');
});

// Xác thực tài khoản
Route::get('/dang-nhap', [AuthController::class, 'showLogin'])->name('login');
Route::post('/dang-nhap', [AuthController::class, 'login']);
Route::get('/dang-ky', [AuthController::class, 'showRegister'])->name('register');
Route::post('/dang-ky', [AuthController::class, 'register']);
Route::post('/dang-xuat', [AuthController::class, 'logout'])->name('logout');
Route::get('/quen-mat-khau', function() { return view('quen-mat-khau'); })->name('password.request');
Route::get('/doi-mat-khau', function() { return view('doi-mat-khau'); })->name('password.reset');

// Thông tin khách hàng & Hồ sơ cá nhân (Yêu cầu đăng nhập)
Route::middleware('auth')->group(function () {
    Route::get('/khach-hang', [CustomerController::class, 'index'])->name('customer.index');
    Route::get('/thong-tin-khach-hang', [CustomerController::class, 'index'])->name('customer.profile');
    Route::get('/tai-khoan', [CustomerController::class, 'index'])->name('customer.account');
    Route::put('/khach-hang/cap-nhat', [CustomerController::class, 'updateProfile'])->name('customer.update');
    Route::put('/khach-hang/doi-mat-khau', [CustomerController::class, 'updatePassword'])->name('customer.password');
});

// Trang tĩnh
Route::get('/gioi-thieu', function () { return view('gioi-thieu'); })->name('about');
Route::get('/lien-he', function () { return view('lien-he'); })->name('contact');

// Chuyển đổi ngôn ngữ Việt / Anh
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['vi', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

/*
|--------------------------------------------------------------------------
| Admin Management Routes (Mazer Admin Template from dist)
|--------------------------------------------------------------------------
*/

Route::group(['prefix' => 'admin', 'middleware' => [AdminMiddleware::class]], function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.dashboard');

    // Quản lý sản phẩm
    Route::get('/products', [AdminProductController::class, 'index'])->name('admin.products.index');
    Route::get('/products/create', [AdminProductController::class, 'create'])->name('admin.products.create');
    Route::post('/products', [AdminProductController::class, 'store'])->name('admin.products.store');
    Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('admin.products.edit');
    Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('admin.products.update');
    Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('admin.products.destroy');

    // Quản lý đơn hàng
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('admin.orders.index');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('admin.orders.show');
    Route::post('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('admin.orders.status');

    // Quản lý kiểm định QC55
    Route::get('/inspections', [AdminInspectionController::class, 'index'])->name('admin.inspections.index');
    Route::get('/inspections/create', [AdminInspectionController::class, 'create'])->name('admin.inspections.create');
    Route::post('/inspections', [AdminInspectionController::class, 'store'])->name('admin.inspections.store');

    // Quản lý Thu cũ đổi mới
    Route::get('/trade-ins', [AdminTradeInController::class, 'index'])->name('admin.tradeins.index');
    Route::post('/trade-ins/{id}/status', [AdminTradeInController::class, 'updateStatus'])->name('admin.tradeins.status');
});

// Chuyển đổi ngôn ngữ session
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['vi', 'en'])) {
        session(['emi_lang' => $locale]);
    }
    return response()->json(['status' => 'ok', 'locale' => $locale]);
});

