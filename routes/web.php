<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SpkController;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

// Proxy media dari backend CI4 agar gambar tampil lewat 1 tunnel/domain saja
Route::get('/backend-media/{path}', function (string $path) {
    if (str_contains($path, '..')) {
        abort(404);
    }

    $target = rtrim((string) config('siram.backend_url'), '/') . '/' . ltrim($path, '/');

    try {
        $response = Http::connectTimeout(3)->timeout(10)->get($target);
    } catch (\Throwable) {
        abort(502);
    }

    if (!$response->successful()) {
        abort($response->status());
    }

    return response($response->body(), 200)
        ->header('Content-Type', $response->header('Content-Type') ?: 'application/octet-stream')
        ->header('Cache-Control', 'public, max-age=3600');
})->where('path', '.*')->name('backend.media');

// Halaman Publik B2C
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/layanan', [HomeController::class, 'services'])->name('services.index');
Route::get('/tema/bandingkan', [HomeController::class, 'compareThemes'])->name('themes.compare');
Route::get('/tema/{code}', [HomeController::class, 'themeDetail'])->name('themes.show');

// Simulasi SPK SAW (7 Tema Taman Tropis Pontianak)
Route::get('/spk', [SpkController::class, 'index'])->name('spk.index');
Route::post('/spk/hitung', [SpkController::class, 'calculate'])->middleware('throttle:20,1')->name('spk.calculate');
Route::post('/spk/export-pdf', [SpkController::class, 'exportPdf'])->middleware('throttle:20,1')->name('spk.export-pdf');

// Autentikasi Pelanggan
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.submit');
Route::post('/login/google', [AuthController::class, 'loginWithGoogle'])->middleware('throttle:10,1')->name('login.google');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:10,1')->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Area Pelanggan Terautentikasi
Route::middleware('customer.auth')->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');

    // Profil Pelanggan
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/avatar', [ProfileController::class, 'uploadAvatar'])->name('profile.avatar');
    Route::put('/profil/password', [ProfileController::class, 'changePassword'])->middleware('throttle:10,1')->name('profile.password');

    // Booking & Proyek
    Route::get('/booking', [CustomerController::class, 'createBooking'])->name('booking.create');
    Route::post('/booking', [CustomerController::class, 'storeBooking'])->middleware('throttle:20,1')->name('booking.store');

    Route::get('/proyek', [CustomerController::class, 'projects'])->name('projects.index');
    Route::get('/proyek/{id}', [CustomerController::class, 'projectDetail'])->whereNumber('id')->name('projects.show');
    Route::post('/proyek/{id}/approve-design', [CustomerController::class, 'approveDesign'])->whereNumber('id')->name('projects.approve-design');
    Route::post('/proyek/{id}/request-revision', [CustomerController::class, 'requestDesignRevision'])->whereNumber('id')->name('projects.request-revision');
    Route::post('/proyek/{id}/upload-location', [CustomerController::class, 'uploadLocationPhoto'])->whereNumber('id')->name('projects.upload-location');
    Route::post('/proyek/{id}/upload-payment', [CustomerController::class, 'uploadPaymentProof'])->whereNumber('id')->name('projects.upload-payment');
    Route::post('/proyek/{id}/pay', [CustomerController::class, 'payMidtrans'])->whereNumber('id')->name('projects.pay');

    // Wishlist Tema Favorit
    Route::get('/favorit', [CustomerController::class, 'wishlists'])->name('wishlists.index');
    Route::post('/favorit', [CustomerController::class, 'storeWishlist'])->name('wishlists.store');
    Route::delete('/favorit/{themeCode}', [CustomerController::class, 'destroyWishlist'])->name('wishlists.destroy');

    // Pusat Notifikasi
    Route::get('/notifikasi', [CustomerController::class, 'notifications'])->name('notifications.index');
    Route::post('/notifikasi/read-all', [CustomerController::class, 'markAllNotificationsRead'])->name('notifications.read-all');
    Route::post('/notifikasi/{id}/read', [CustomerController::class, 'markNotificationRead'])->whereNumber('id')->name('notifications.read');

    // Riwayat Pembayaran & Invoice PDF
    Route::get('/pembayaran', [CustomerController::class, 'payments'])->name('payments.index');
    Route::get('/pembayaran/{id}/invoice', [CustomerController::class, 'downloadInvoice'])->whereNumber('id')->name('payments.invoice');

    // Chat Konsultasi
    Route::get('/chat', [CustomerController::class, 'chat'])->name('chat.index');
    Route::get('/chat/poll', [CustomerController::class, 'pollChat'])->name('chat.poll');
    Route::post('/chat/send', [CustomerController::class, 'sendChat'])->middleware('throttle:30,1')->name('chat.send');
});
