<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Customer\AuthController as CustomerAuthController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ShipmentController as AdminShipmentController;
use App\Http\Controllers\Admin\RateController as AdminRateController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

// =============================================
// PUBLIC ROUTES
// =============================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cek-tarif', [HomeController::class, 'cekTarif'])->name('cek-tarif');
Route::post('/hitung-tarif', [HomeController::class, 'hitungTarif'])->name('hitung-tarif');
Route::get('/drop-points', [HomeController::class, 'dropPoints'])->name('drop-points');
Route::get('/vouchers', [HomeController::class, 'vouchers'])->name('vouchers');
Route::post('get-courier-fee', [CustomerDashboardController::class, 'getCourierFee'])->name('get-courier-fee');
Route::post('get-shipping-cost', [CustomerDashboardController::class, 'getShippingCost'])->name('get-shipping-cost');
Route::get('/get-cities/{provinceId}', [CustomerDashboardController::class, 'getCitiesByProvince']);
Route::get('/get-districts/{cityId}', [CustomerDashboardController::class, 'getDistrictsByCity']);
Route::post('/get-branches-by-city', [CustomerDashboardController::class, 'getBranchesByCityName']);
Route::get('/get-branches/{cityId}', [CustomerDashboardController::class, 'getBranchesByCity']);
Route::post('/customer/confirm-midtrans-payment', [CustomerDashboardController::class, 'confirmMidtransPayment']);
Route::post('/customer/cancel-request', [CustomerDashboardController::class, 'requestCancel'])->name('customer.cancel-request');
Route::post('/get-branches-by-city-name', [App\Http\Controllers\Customer\DashboardController::class, 'getBranchesByCityName']);
Route::get('/tracking', [App\Http\Controllers\HomeController::class, 'tracking'])->name('public.tracking');
Route::get('/tracking/api', [HomeController::class, 'trackingApi'])->name('public.tracking.api');

// =============================================
// CUSTOMER ROUTES
// =============================================
Route::prefix('customer')->name('customer.')->group(function () {

    Route::post('store-order', [CustomerDashboardController::class, 'storeOrder'])->name('store-order');
    Route::get('/about', [CustomerDashboardController::class, 'aboutUs'])->name('about');
    Route::get('/contact', [CustomerDashboardController::class, 'contactUs'])->name('contact');
    Route::post('/contact/store', [CustomerDashboardController::class, 'storeContactMessage'])->name('contact.store');
    Route::post('/check-payment', [CustomerDashboardController::class, 'checkPaymentStatus'])->name('check-payment');
    
    // Guest Customer (belum login)
    Route::middleware('guest:customer')->group(function () {
        Route::get('login', [CustomerAuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [CustomerAuthController::class, 'login']);
        Route::get('register', [CustomerAuthController::class, 'showRegisterForm'])->name('register');
        Route::post('register', [CustomerAuthController::class, 'register']);
        
        Route::get('verify-otp/{phone}', [CustomerAuthController::class, 'showVerifyOtp'])->name('verify-otp');
        Route::post('verify-otp/{phone}', [CustomerAuthController::class, 'verifyOtp'])->name('verify-otp');
        Route::post('resend-otp', [CustomerAuthController::class, 'resendOtp'])->name('resend-otp');
        
        Route::get('auth/google', [CustomerAuthController::class, 'redirectToGoogle'])->name('google.redirect');
        Route::get('auth/google/callback', [CustomerAuthController::class, 'handleGoogleCallback'])->name('google.callback');
    });
    
    // Auth Customer (sudah login)
    Route::middleware('customer.auth')->group(function () {
        Route::post('logout', [CustomerAuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
        Route::get('shipments', [CustomerDashboardController::class, 'shipments'])->name('shipments');
        Route::get('shipments/create', [CustomerDashboardController::class, 'createShipment'])->name('shipments.create');
        Route::post('shipments', [CustomerDashboardController::class, 'storeShipment'])->name('shipments.store');
        Route::get('shipments/{id}', [CustomerDashboardController::class, 'showShipment'])->name('shipments.show');
        Route::get('track', [CustomerDashboardController::class, 'track'])->name('track');
        Route::get('profile', [CustomerDashboardController::class, 'profile'])->name('profile');
        Route::put('profile', [CustomerDashboardController::class, 'updateProfile'])->name('profile.update');
        Route::get('addresses', [CustomerDashboardController::class, 'addresses'])->name('addresses');
        Route::get('single-order', [CustomerDashboardController::class, 'singleOrder'])->name('single-order');
        
        Route::get('order-success/{id}', [CustomerDashboardController::class, 'orderSuccess'])->name('order.success');
        Route::get('pickup', [CustomerDashboardController::class, 'pickup']);
        Route::get('dropoff', [CustomerDashboardController::class, 'dropoff']);
        
        // ROUTE AJAX TRACKING
        Route::get('tracking-data', [CustomerDashboardController::class, 'getTrackingData'])->name('tracking-data');
        Route::get('shipment-detail/{id}', [CustomerDashboardController::class, 'shipmentDetail'])->name('shipment.detail');

        // ROUTE UNTUK STATISTIK - TANPA PREFIX customer. karena sudah ada di group
        Route::get('all-shipments', [CustomerDashboardController::class, 'allShipments'])->name('all-shipments');
        Route::get('active-shipments', [CustomerDashboardController::class, 'activeShipments'])->name('active-shipments');
        Route::get('expense-shipments', [CustomerDashboardController::class, 'expensesShipments'])->name('expense-shipments');
        Route::get('unpaid-shipments', [CustomerDashboardController::class, 'unpaidShipments'])->name('unpaid-shipments');

        Route::get('notifications', [CustomerDashboardController::class, 'getNotifications'])->name('notifications');
        Route::post('notifications/mark-read', [CustomerDashboardController::class, 'markNotificationRead'])->name('notifications.mark-read');
        Route::post('notifications/clear', [CustomerDashboardController::class, 'clearNotifications'])->name('notifications.clear');

        Route::get('address-book', [CustomerDashboardController::class, 'getAddressBook']);
        Route::post('address-book', [CustomerDashboardController::class, 'saveAddressBook']);
        Route::post('/check-payment', [CustomerDashboardController::class, 'checkPaymentStatus']);
        Route::post('/process-payment-code', [CustomerDashboardController::class, 'processPaymentCode']);

        Route::post('/confirm-payment-proof', [CustomerDashboardController::class, 'confirmPaymentWithProof']);
        Route::get('/tracking-data/{id}', [CustomerDashboardController::class, 'getTrackingData'])->name('customer.tracking.data');

        Route::get('track-by-number/{trackingNumber}', [CustomerDashboardController::class, 'trackByNumber'])->name('customer.track.by.number');
        // Customer routes
        // Route::post('/customer/cancel-request', [CustomerDashboardController::class, 'requestCancel'])->name('customer.cancel-request');

        Route::get('/profile', [CustomerDashboardController::class, 'profile'])->name('profile');
        Route::put('/profile/update', [CustomerDashboardController::class, 'updateProfile'])->name('profile.update');
        Route::put('/profile/password', [CustomerDashboardController::class, 'updatePassword'])->name('profile.password');
        Route::get('/profile/statistics', [CustomerDashboardController::class, 'getProfileStatistics'])->name('profile.statistics');
        
        // Kiriman Saya (semua pesanan)
        Route::get('/shipments', [CustomerDashboardController::class, 'allShipments'])->name('shipments');

        Route::get('/cek-tarif', [CustomerDashboardController::class, 'cekTarif'])->name('cek-tarif');
        Route::get('/drop-points', [CustomerDashboardController::class, 'dropPoints'])->name('drop-points');
        Route::get('/faq', [CustomerDashboardController::class, 'faq'])->name('faq');
        
        
    });
});

// Redirect /customer ke dashboard jika sudah login, atau ke login jika belum
Route::get('/customer', function () {
    if (Auth::guard('customer')->check()) {
        return redirect()->route('customer.dashboard');
    }
    return redirect()->route('customer.login');
});

// =============================================
// ADMIN AUTH ROUTES (DILUAR middleware auth:admin)
// =============================================
Route::prefix('admin')->name('admin.')->group(function () {
    // Guest routes (belum login)
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
    });
    
    // Auth routes (sudah login)
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        
        // Routes untuk melihat daftar tugas kurir
        Route::get('/penjemputan-saya', [AdminDashboardController::class, 'daftarPenjemputanSaya'])->name('penjemputan.saya');
        Route::get('/pengiriman-saya', [AdminDashboardController::class, 'daftarPengirimanSaya'])->name('pengiriman.saya');
        
        // Route untuk detail, tracking, upload bukti
        Route::get('/paket/{id}', [AdminDashboardController::class, 'detailPaket'])->name('paket.detail');
        Route::post('/tambah-tracking', [AdminDashboardController::class, 'tambahTracking'])->name('tambah.tracking');
        Route::post('/upload-bukti-cash/{id}', [AdminDashboardController::class, 'uploadBuktiCash'])->name('upload.bukti.cash');
        
        // Route untuk scan
        Route::post('/scan-order', [AdminDashboardController::class, 'scanOrder'])->name('courier.scan-order');
        
        // Chart data
        Route::get('/chart-data', [AdminDashboardController::class, 'chartData'])->name('chart.data');

        // Riwayat untuk kurir
        Route::get('/riwayat-penjemputan', [AdminDashboardController::class, 'riwayatPenjemputan'])->name('riwayat.penjemputan');
        Route::get('/riwayat-pengiriman', [AdminDashboardController::class, 'riwayatPengiriman'])->name('riwayat.pengiriman');

        Route::get('/export-pengiriman', [AdminDashboardController::class, 'exportPengiriman'])->name('export.pengiriman');
        Route::get('/export-penjemputan', [AdminDashboardController::class, 'exportPenjemputan'])->name('export.penjemputan');
        
        Route::get('/profile', [App\Http\Controllers\Admin\DashboardController::class, 'profile'])->name('profile');
        Route::put('/profile/update', [App\Http\Controllers\Admin\DashboardController::class, 'updateProfile'])->name('profile.update');
        Route::put('/profile/password', [App\Http\Controllers\Admin\DashboardController::class, 'updatePassword'])->name('profile.password');
        Route::post('/profile/update-photo', [App\Http\Controllers\Admin\DashboardController::class, 'updatePhoto'])->name('profile.update-photo');

        // Cashier routes
        Route::get('/cashier', [AdminDashboardController::class, 'cashierIndex'])->name('cashier.index');
        Route::get('/cashier/create', [AdminDashboardController::class, 'cashierCreate'])->name('cashier.create');
        Route::post('/cashier/confirm-payment', [AdminDashboardController::class, 'cashierConfirmPayment'])->name('cashier.confirm-payment');
        Route::get('/cashier/paket/{id}', [AdminDashboardController::class, 'cashierDetailPaket'])->name('cashier.paket.detail');
        Route::get('/cashier/get-order/{id}', [AdminDashboardController::class, 'cashierGetOrder']);
        Route::post('/cashier/update-order/{id}', [AdminDashboardController::class, 'cashierUpdateOrder'])->name('cashier.update-order');
        Route::put('/cashier/update-order/{id}', [AdminDashboardController::class, 'cashierUpdateOrder'])->name('cashier.update-order.put');
        Route::delete('/cashier/delete-order/{id}', [AdminDashboardController::class, 'cashierDeleteOrder']);
        Route::get('/cashier/edit/{id}', [AdminDashboardController::class, 'cashierEditOrder'])->name('cashier.edit');
        Route::get('/cashier/export-pengiriman', [AdminDashboardController::class, 'exportRiwayatPengirimanCashier'])->name('cashier.export-pengiriman');
        Route::get('/cashier/export-penerimaan', [AdminDashboardController::class, 'exportRiwayatPenerimaanCashier'])->name('cashier.export-penerimaan');


        // Dashboard administrasi
        Route::get('/administrasi', [AdminDashboardController::class, 'administrasiIndex'])->name('index');
        Route::get('/administrasi/paket/{id}', [AdminDashboardController::class, 'detailPaketAdmin'])->name('administrasi.paket.detail');
        Route::get('/administrasi/about-us', [AdminDashboardController::class, 'aboutUs'])->name('about-us');
        Route::post('/administrasi/save-about', [AdminDashboardController::class, 'saveAbout'])->name('save-about');
        Route::get('/administrasi/contact', [AdminDashboardController::class, 'contact'])->name('contact');
        Route::post('/administrasi/save-contact', [AdminDashboardController::class, 'saveContact'])->name('save-contact');
        Route::post('/add-user', [AdminDashboardController::class, 'addUser'])->name('add-user');
        Route::post('/administrasi/save-settings', [AdminDashboardController::class, 'saveSettings'])->name('save-settings');
        Route::post('/administrasi/save-about', [AdminDashboardController::class, 'saveAbout'])->name('save-about');
        Route::post('/administrasi/upload-logo', [AdminDashboardController::class, 'uploadLogo'])->name('upload-logo');
        Route::post('/administrasi/add-carousel', [AdminDashboardController::class, 'addCarousel'])->name('add-carousel');
        Route::get('/administrasi/carousel', [AdminDashboardController::class, 'carousel'])->name('carousel');
        Route::post('/administrasi/add-carousel', [AdminDashboardController::class, 'addCarousel'])->name('add-carousel');
        Route::delete('/administrasi/carousel/{id}', [AdminDashboardController::class, 'deleteCarousel'])->name('delete-carousel');
        Route::get('/administrasi/kurir', [AdminDashboardController::class, 'kurir'])->name('kurir');
        Route::post('/administrasi/add-kurir', [AdminDashboardController::class, 'addKurir'])->name('add-kurir');
        Route::delete('/administrasi/kurir/{id}', [AdminDashboardController::class, 'deleteKurir'])->name('delete-kurir');
        Route::get('/administrasi/pengiriman', [AdminDashboardController::class, 'pengiriman'])->name('pengiriman');
        Route::post('/administrasi/assign-courier/{id}', [AdminDashboardController::class, 'assignCourier'])->name('assign-courier');
        Route::get('/administrasi/penjemputan', [AdminDashboardController::class, 'penjemputan'])->name('penjemputan');
        Route::get('/administrasi/tracking', [AdminDashboardController::class, 'tracking'])->name('tracking');
        Route::get('/administrasi/paket/{id}/tracking', [AdminDashboardController::class, 'updateTracking'])->name('administrasi.update.tracking');
        Route::post('/administrasi/paket/{id}/update-tracking', [AdminDashboardController::class, 'adminUpdateTracking'])->name('administrasi.update.tracking.submit');
        Route::get('/administrasi/message', [AdminDashboardController::class, 'message'])->name('message');
        Route::get('/administrasi/message/{id}', [AdminDashboardController::class, 'getMessage'])->name('get-message');
        Route::post('/administrasi/message/{id}/read', [AdminDashboardController::class, 'markMessageRead'])->name('mark-message-read');
        Route::delete('/administrasi/message/{id}', [AdminDashboardController::class, 'deleteMessage'])->name('delete-message');
        Route::post('/administrasi/set-branch-filter', [AdminDashboardController::class, 'setBranchFilter'])->name('set-branch-filter');
        Route::post('/administrasi/clear-branch-filter', [AdminDashboardController::class, 'clearBranchFilter'])->name('clear-branch-filter');
        Route::post('/administrasi/paket/{id}/update-status', [AdminDashboardController::class, 'updateStatusPaket'])->name('administrasi.update.status.paket');
        Route::get('/administrasi/user/{id}/edit', [AdminDashboardController::class, 'editUser'])->name('edit-user');
        Route::put('/administrasi/user/{id}', [AdminDashboardController::class, 'updateUser'])->name('update-user');
        Route::get('/administrasi/carousel/{id}/edit', [AdminDashboardController::class, 'editCarousel'])->name('edit-carousel');
        Route::put('/administrasi/carousel/{id}', [AdminDashboardController::class, 'updateCarousel'])->name('update-carousel');
        Route::get('/administrasi/pengajuan', [AdminDashboardController::class, 'pengajuanPembatalan'])->name('pengajuan');
        Route::put('/administrasi/pengajuan/{id}', [AdminDashboardController::class, 'updatePengajuanPembatalan'])->name('update-pengajuan');

        Route::get('/manager/dashboard', [AdminDashboardController::class, 'managerDashboard'])->name('dashboard');
        Route::get('/manager/monitoring', [AdminDashboardController::class, 'managerMonitoring'])->name('monitoring');
        Route::get('/manager/export-shipments', [AdminDashboardController::class, 'managerExportShipments'])->name('export.shipments');
        Route::get('/manager/users', [AdminDashboardController::class, 'managerUsers'])->name('users');
        Route::get('/manager/administrasi/user/{id}', [AdminDashboardController::class, 'getUserDetail'])->name('get-user');
        Route::get('/manager/customers', [AdminDashboardController::class, 'managerCustomers'])->name('customers');
        Route::get('/manager/reports', [AdminDashboardController::class, 'managerReports'])->name('reports');
        
        Route::post('/manager/add-user', [AdminDashboardController::class, 'managerAddUser'])->name('manager.add-user');
        Route::get('/manager/customer/{id}', [AdminDashboardController::class, 'managerGetCustomer'])->name('customer');
        Route::get('/manager/export-report', [AdminDashboardController::class, 'managerExportReport'])->name('export');

        // Manager - Edit User
        Route::get('/manager/user/{id}/edit', [AdminDashboardController::class, 'managerEditUser'])->name('manager.edit-user');
        Route::put('/manager/user/{id}', [AdminDashboardController::class, 'managerUpdateUser'])->name('manager.update-user');
        Route::get('/manager/user/{id}', [AdminDashboardController::class, 'getUserDetail'])->name('administrasi.user.detail');
        Route::delete('/manager/user/{id}', [AdminDashboardController::class, 'managerDeleteUser'])->name('manager.delete-user');
        Route::get('/manager/paket/{id}', [AdminDashboardController::class, 'managerDetailPaket'])->name('manager.paket.detail');

        // Di dalam group auth:admin, bagian manager routes
        Route::get('/manager/master-data', [AdminDashboardController::class, 'managerMasterData'])->name('manager.master-data');
        Route::post('/manager/master-data/branch', [AdminDashboardController::class, 'managerStoreBranch'])->name('manager.store-branch');
        Route::put('/manager/master-data/branch/{id}', [AdminDashboardController::class, 'managerUpdateBranch'])->name('manager.update-branch');
        Route::delete('/manager/master-data/branch/{id}', [AdminDashboardController::class, 'managerDeleteBranch'])->name('manager.delete-branch');

        Route::post('/manager/master-data/province', [AdminDashboardController::class, 'managerStoreProvince'])->name('manager.store-province');
        Route::put('/manager/master-data/province/{id}', [AdminDashboardController::class, 'managerUpdateProvince'])->name('manager.update-province');
        Route::delete('/manager/master-data/province/{id}', [AdminDashboardController::class, 'managerDeleteProvince'])->name('manager.delete-province');

        Route::post('/manager/master-data/city', [AdminDashboardController::class, 'managerStoreCity'])->name('manager.store-city');
        Route::put('/manager/master-data/city/{id}', [AdminDashboardController::class, 'managerUpdateCity'])->name('manager.update-city');
        Route::delete('/manager/master-data/city/{id}', [AdminDashboardController::class, 'managerDeleteCity'])->name('manager.delete-city');

        Route::post('/manager/master-data/district', [AdminDashboardController::class, 'managerStoreDistrict'])->name('manager.store-district');
        Route::put('/manager/master-data/district/{id}', [AdminDashboardController::class, 'managerUpdateDistrict'])->name('manager.update-district');
        Route::delete('/manager/master-data/district/{id}', [AdminDashboardController::class, 'managerDeleteDistrict'])->name('manager.delete-district');

        Route::post('/manager/master-data/rate', [AdminDashboardController::class, 'managerStoreRate'])->name('manager.store-rate');
        Route::put('/manager/master-data/rate/{id}', [AdminDashboardController::class, 'managerUpdateRate'])->name('manager.update-rate');
        Route::delete('/manager/master-data/rate/{id}', [AdminDashboardController::class, 'managerDeleteRate'])->name('manager.delete-rate');

        Route::get('/manager/get-cities/{provinceId}', [AdminDashboardController::class, 'managerGetCitiesByProvince']);
        Route::get('/manager/get-districts/{cityId}', [AdminDashboardController::class, 'managerGetDistrictsByCity']);

        Route::get('/manager/master-data/branch/{id}', [AdminDashboardController::class, 'managerGetBranch']);
        Route::get('/manager/master-data/province/{id}', [AdminDashboardController::class, 'managerGetProvince']);
        Route::get('/manager/master-data/city/{id}', [AdminDashboardController::class, 'managerGetCity']);
        Route::get('/manager/master-data/district/{id}', [AdminDashboardController::class, 'managerGetDistrict']);
        Route::get('/manager/master-data/rate/{id}', [AdminDashboardController::class, 'managerGetRate']);

        Route::get('/manager/master-data/branch/{id}/edit', [AdminDashboardController::class, 'managerEditBranch'])->name('manager.edit-branch');
        Route::get('/manager/master-data/province/{id}/edit', [AdminDashboardController::class, 'managerEditProvince'])->name('manager.edit-province');
        Route::get('/manager/master-data/city/{id}/edit', [AdminDashboardController::class, 'managerEditCity'])->name('manager.edit-city');
        Route::get('/manager/master-data/district/{id}/edit', [AdminDashboardController::class, 'managerEditDistrict'])->name('manager.edit-district');
        Route::get('/manager/master-data/rate/{id}/edit', [AdminDashboardController::class, 'managerEditRate'])->name('manager.edit-rate');

        Route::get('/manager/messages', [AdminDashboardController::class, 'managerMessages'])->name('manager.messages');
        Route::get('/manager/message/{id}', [AdminDashboardController::class, 'managerGetMessage'])->name('manager.get-message');
        Route::post('/manager/message/{id}/read', [AdminDashboardController::class, 'managerMarkMessageRead'])->name('manager.mark-message-read');
        Route::delete('/manager/message/{id}', [AdminDashboardController::class, 'managerDeleteMessage'])->name('manager.delete-message');

    });
});

// Redirect /admin ke /admin/login
Route::get('/admin', function () {
    if (Auth::guard('admin')->check()) {
        return redirect('/admin/dashboard');
    }
    return redirect('/admin/login');
});