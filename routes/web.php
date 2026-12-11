<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AdminController; // buat controller baru untuk admin related
use App\Http\Controllers\TiketController;
use App\Http\Controllers\MidtransController;


// --- GUEST ROUTES (Bisa diakses tanpa login) ---
Route::get('/', [UserController::class, 'index'])->name('home');
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::get('/check-nik', [AuthController::class, 'checkNik'])->name('register.checkNik');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Routes untuk Password Reset
Route::get('/forgot-password', [AuthController::class, 'forgotPasswordForm'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'processForgotPassword'])->name('password.forgot');
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPasswordForm'])->name('password.show-reset');
Route::post('/reset-password', [AuthController::class, 'processResetPassword'])->name('password.reset');

// --- ADMIN ROUTES (Hanya Admin) ---
Route::middleware(['IsAdmin'])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'beranda'])->name('admin.dashboard');

    // Manajemen Member (Pendaki)
    Route::get('/daftarMember', [AdminController::class, 'daftarMember'])->name('admin.daftarMember');
    Route::get('/editMember/{id}', [AdminController::class, 'editMember'])->name('admin.editMember');
    Route::put('/updateMember/{id}', [AdminController::class, 'updateMember'])->name('admin.updateMember');

    // Manajemen Pendaftaran
    Route::get('/pendaftar', [BookingController::class, 'index'])->name('admin.pendaftar');
    Route::get('/pendaftar/{id}', [BookingController::class, 'adminShow'])->name('admin.pendaftar.show');

    // TAMBAHAN ROUTE CHECK IN DAN CHECK OUT
    Route::post('/checkin/{id}', [AdminController::class, 'checkIn'])->name('admin.checkin');
    Route::post('/checkout/{id}', [AdminController::class, 'checkOut'])->name('admin.checkout');
    // Manajemen Berita (Landing Page)
    Route::resource('news', \App\Http\Controllers\Admin\NewsController::class)->names('admin.news');

    // Pengaturan Kuota
    Route::post('/settings/quota', [AdminController::class, 'updateQuota'])->name('admin.settings.quota.update');

    // TAMBAHKAN ROUTE INI: Route hapus khusus Admin
    Route::delete('/pendaftar/{id}', [BookingController::class, 'destroy'])->name('admin.bookings.destroy');

    Route::post('/pendaftar/bulk-delete', [BookingController::class, 'bulkDelete'])->name('admin.bookings.bulkDelete');
    

    // Route untuk fitur QR Scanner (Dekripsi AES)
    Route::post('/scan-ticket', [AdminController::class, 'scanTicket'])->name('admin.scanTicket');

});

// --- USER ROUTES (Pendaki yang sudah Login) ---
Route::middleware(['auth'])->group(function () {
    // Pendaftaran & Riwayat
    Route::get('/formPendaftaran', [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/formPendaftaran', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/riwayatPendaftaran', [BookingController::class, 'riwayatPendaftaran'])->name('riwayatPendaftaran');
    Route::get('/booking/show/{id}', [BookingController::class, 'show'])->name('booking.show');
    Route::delete('/booking/batal/{id}', [BookingController::class, 'batalPembayaran'])->name('booking.batal');
    Route::delete('/bookings/{id}', [BookingController::class, 'destroy'])->name('bookings.destroy');

    // Pembayaran & Tiket
    Route::post('/bayar/{id}', [BookingController::class, 'bayar'])->name('booking.bayar');
    Route::get('/tiket/{id}', [TiketController::class, 'show'])->name('tiket.show');

    // Helper/API internal
    Route::get('/find-user/{id}', [BookingController::class, 'findUser']);
    Route::get('/check-quota', [BookingController::class, 'checkQuota'])->name('booking.checkQuota');
});

// Rute untuk melihat dan update Data Pendaki (Profil)
Route::group(['middleware' => ['auth']], function () {
    Route::get('/profil', function () {
        return view('profil');
    })->name('profil.saya');

    Route::put('/profil/update', [UserController::class, 'updateProfil'])->name('profil.update');
});

// --- MIDTRANS CALLBACK (Biasanya diluar middleware auth agar bisa diakses server Midtrans) ---
Route::post('/midtrans/callback', [BookingController::class, 'callback']);