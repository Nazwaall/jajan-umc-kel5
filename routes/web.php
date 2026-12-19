<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Buyer\CatalogController;
use App\Http\Controllers\Buyer\CartController;
use App\Http\Controllers\Buyer\CheckoutController;
use App\Http\Controllers\Buyer\OrderController;
use App\Http\Controllers\Seller\SellerDashboardController;
use App\Http\Controllers\Admin\AdminDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes - Marketplace Digital UMKM UMC
|--------------------------------------------------------------------------
*/

// Public / Guest Routes
Route::get('/', [CatalogController::class, 'landing'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('buyer.catalog');
Route::get('/umkm/{id}', [CatalogController::class, 'umkmDetail'])->name('buyer.umkm.detail');
Route::get('/api/produk/{id}', [CatalogController::class, 'productDetail'])->name('buyer.product.api');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Seller Registration & Status
Route::get('/daftar-penjual', [AuthController::class, 'showSellerRegister'])->name('seller.register');
Route::post('/daftar-penjual', [AuthController::class, 'sellerRegister'])->name('seller.register.post');
Route::get('/status-pendaftaran', [AuthController::class, 'sellerRegistrationStatus'])->name('seller.registration.status');

// Google OAuth simulation for demo/local environment
Route::get('/auth/google', [AuthController::class, 'googleSimulate'])->name('auth.google');
Route::post('/auth/google', [AuthController::class, 'handleGoogleSimulate'])->name('auth.google.post');

// Demo Quick Login Switcher
Route::get('/quick-login/{role}', [AuthController::class, 'quickLogin'])->name('quick.login');

// Buyer Protected Routes
Route::middleware(['auth', 'role:buyer'])->group(function () {
    // Buyer Beranda / Dashboard
    Route::get('/beranda', [OrderController::class, 'dashboard'])->name('buyer.dashboard');

    // Cart
    Route::get('/keranjang', [CartController::class, 'index'])->name('buyer.cart');
    Route::post('/keranjang/tambah', [CartController::class, 'add'])->name('buyer.cart.add');
    Route::post('/keranjang/update/{id}', [CartController::class, 'update'])->name('buyer.cart.update');
    Route::post('/keranjang/hapus/{id}', [CartController::class, 'remove'])->name('buyer.cart.remove');
    Route::post('/keranjang/kosongkan', [CartController::class, 'clear'])->name('buyer.cart.clear');

    // Checkout & Payment
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('buyer.checkout');
    Route::post('/checkout', [CheckoutController::class, 'process'])->name('buyer.checkout.process');
    Route::get('/pembayaran/{order_code}', [CheckoutController::class, 'paymentScreen'])->name('buyer.checkout.payment');
    Route::post('/pembayaran/{order_code}/simulasi-sukses', [CheckoutController::class, 'simulatePaymentSuccess'])->name('buyer.checkout.simulate_success');

    // Orders History & Tracking
    Route::get('/pesanan-saya', [OrderController::class, 'index'])->name('buyer.orders');
    Route::get('/pesanan-saya/{order_code}', [OrderController::class, 'show'])->name('buyer.orders.show');
    Route::post('/pesanan-saya/{order_code}/ajukan-pembatalan', [OrderController::class, 'requestCancellation'])->name('buyer.orders.cancel');
    Route::post('/pesanan-saya/{order_code}/konfirmasi-diterima', [OrderController::class, 'confirmReceived'])->name('buyer.orders.confirm_received');
});

// Seller Protected Routes
Route::middleware(['auth', 'role:seller'])->prefix('penjual')->name('seller.')->group(function () {
    Route::get('/dashboard', [SellerDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/pesanan', [SellerDashboardController::class, 'orders'])->name('orders');
    Route::get('/pesanan/{id}', [SellerDashboardController::class, 'showOrder'])->name('orders.show');
    Route::post('/pesanan/{id}/terima', [SellerDashboardController::class, 'confirmOrder'])->name('orders.confirm');
    Route::post('/pesanan/{id}/tolak', [SellerDashboardController::class, 'rejectOrder'])->name('orders.reject');
    Route::post('/pesanan/{id}/proses', [SellerDashboardController::class, 'processOrder'])->name('orders.process');
    Route::post('/pesanan/{id}/siap-diambil', [SellerDashboardController::class, 'readyOrder'])->name('orders.ready');
    Route::post('/pesanan/{id}/tandai-selesai', [SellerDashboardController::class, 'finishOrder'])->name('orders.finish');
    Route::post('/pesanan/{id}/keputusan-pembatalan', [SellerDashboardController::class, 'handleCancellation'])->name('orders.handle_cancellation');

    // Product Management
    Route::get('/produk', [SellerDashboardController::class, 'products'])->name('products');
    Route::get('/produk/tambah', [SellerDashboardController::class, 'createProduct'])->name('products.create');
    Route::post('/produk/tambah', [SellerDashboardController::class, 'storeProduct'])->name('products.store');
    Route::get('/produk/{id}/edit', [SellerDashboardController::class, 'editProduct'])->name('products.edit');
    Route::post('/produk/{id}/edit', [SellerDashboardController::class, 'updateProduct'])->name('products.update');
    Route::post('/produk/{id}/hapus', [SellerDashboardController::class, 'deleteProduct'])->name('products.delete');

    // UMKM Profile & Sales Reports
    Route::get('/profil-toko', [SellerDashboardController::class, 'profile'])->name('profile');
    Route::post('/profil-toko', [SellerDashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('/laporan', [SellerDashboardController::class, 'salesReport'])->name('reports');
    Route::get('/laporan/export-pdf', [SellerDashboardController::class, 'exportSalesPdf'])->name('reports.export_pdf');
    Route::get('/laporan/export-excel', [SellerDashboardController::class, 'exportSalesExcel'])->name('reports.export_excel');
});

// Admin Protected Routes
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])->name('dashboard');

    // Seller Verifications
    Route::get('/verifikasi-penjual', [AdminDashboardController::class, 'sellerVerifications'])->name('verifications');
    Route::get('/verifikasi-penjual/{id}', [AdminDashboardController::class, 'showVerification'])->name('verifications.show');
    Route::post('/verifikasi-penjual/{id}/setujui', [AdminDashboardController::class, 'approveSeller'])->name('verifications.approve');
    Route::post('/verifikasi-penjual/{id}/tolak', [AdminDashboardController::class, 'rejectSeller'])->name('verifications.reject');
    Route::post('/verifikasi-penjual/{id}/perbaikan', [AdminDashboardController::class, 'revisionSeller'])->name('verifications.revision');

    // UMKM & Transaction Monitoring
    Route::get('/umkm', [AdminDashboardController::class, 'umkmList'])->name('umkm');
    Route::get('/transaksi', [AdminDashboardController::class, 'transactions'])->name('transactions');
    Route::get('/transaksi/{id}', [AdminDashboardController::class, 'showTransaction'])->name('transactions.show');

    // Platform Handling Fee Setting (Fixed or Percentage)
    Route::get('/biaya-penanganan', [AdminDashboardController::class, 'handlingFee'])->name('handling_fee');
    Route::post('/biaya-penanganan', [AdminDashboardController::class, 'updateHandlingFee'])->name('handling_fee.update');

    // Split Payment & Settlement Monitoring
    Route::get('/split-payment', [AdminDashboardController::class, 'splitPaymentMonitor'])->name('split_payment');
    Route::post('/split-payment/{id}/selesai-settlement', [AdminDashboardController::class, 'settlementProcess'])->name('split_payment.settle');

    // Refunds Monitoring
    Route::get('/refunds', [AdminDashboardController::class, 'refundsMonitor'])->name('refunds');
    Route::post('/refunds/{id}/proses', [AdminDashboardController::class, 'processRefund'])->name('refunds.process');

    // System Reports & Export
    Route::get('/laporan', [AdminDashboardController::class, 'reports'])->name('reports');
    Route::get('/laporan/export-pdf', [AdminDashboardController::class, 'exportReportsPdf'])->name('reports.export_pdf');
    Route::get('/laporan/export-excel', [AdminDashboardController::class, 'exportReportsExcel'])->name('reports.export_excel');
});
