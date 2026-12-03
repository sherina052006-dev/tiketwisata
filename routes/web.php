<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DestinationController as AdminDestinationController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ProvinceController as AdminProvinceController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\RoleController as AdminRoleController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentProofController;
use App\Http\Controllers\Pelanggan\BookingController as PelangganBookingController;
use App\Http\Controllers\Pelanggan\DashboardController as PelangganDashboardController;
use App\Http\Controllers\Pengelola\BookingController as PengelolaBookingController;
use App\Http\Controllers\Pengelola\DashboardController as PengelolaDashboardController;
use App\Http\Controllers\Pengelola\DestinationController as PengelolaDestinationController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboardController;
use App\Http\Controllers\Petugas\ValidationController as PetugasValidationController;
use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/wisata', [HomeController::class, 'destinations'])->name('destinations.index');
Route::get('/wisata/{destination:slug}', [HomeController::class, 'show'])->name('destinations.show');
Route::get('/wisata/{destination:slug}/kuota', [HomeController::class, 'quota'])->name('destinations.quota');

// Autentikasi (Khusus Tamu)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
});

// Terautentikasi (Semua Role)
Route::middleware(['auth', 'active'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function (Request $request) {
        return redirect()->route($request->user()->dashboardRoute());
    })->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/bukti-pembayaran/{payment}', [PaymentProofController::class, 'show'])->name('payments.proof');
});

// Panel Pelanggan
Route::middleware(['auth', 'active', 'role:pelanggan'])
    ->prefix('pelanggan')
    ->name('pelanggan.')
    ->group(function () {
        Route::get('/dashboard', [PelangganDashboardController::class, 'index'])->name('dashboard');
        Route::get('/pemesanan', [PelangganBookingController::class, 'index'])->name('bookings.index');
        Route::post('/pemesanan/{destination:slug}', [PelangganBookingController::class, 'store'])->name('bookings.store');
        Route::get('/pemesanan/{booking:booking_code}', [PelangganBookingController::class, 'show'])->name('bookings.show');
        Route::get('/pemesanan/{booking:booking_code}/pembayaran', [PelangganBookingController::class, 'payment'])->name('bookings.payment');
        Route::post('/pemesanan/{booking:booking_code}/pembayaran', [PelangganBookingController::class, 'uploadProof'])->name('bookings.upload-proof');
        Route::post('/pemesanan/{booking:booking_code}/batal', [PelangganBookingController::class, 'cancel'])->name('bookings.cancel');
        Route::get('/pemesanan/{booking:booking_code}/tiket', [PelangganBookingController::class, 'ticket'])->name('bookings.ticket');
        Route::get('/pemesanan/{booking:booking_code}/tiket/pdf', [PelangganBookingController::class, 'downloadPdf'])->name('bookings.ticket.pdf');
    });

// Panel Petugas
Route::middleware(['auth', 'active', 'role:petugas'])
    ->prefix('petugas')
    ->name('petugas.')
    ->group(function () {
        Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('dashboard');
        Route::get('/scan', [PetugasValidationController::class, 'scanner'])->name('scanner');
        Route::post('/validasi', [PetugasValidationController::class, 'verify'])->name('verify');
        Route::get('/tiket', [PetugasValidationController::class, 'tickets'])->name('tickets');
        Route::get('/riwayat', [PetugasValidationController::class, 'history'])->name('history');
    });

// Panel Pengelola Wisata
Route::middleware(['auth', 'active', 'role:pengelola'])
    ->prefix('pengelola')
    ->name('pengelola.')
    ->group(function () {
        Route::get('/dashboard', [PengelolaDashboardController::class, 'index'])->name('dashboard');

        Route::resource('wisata', PengelolaDestinationController::class)
            ->names('destinations')
            ->parameters(['wisata' => 'destination'])
            ->except(['show']);
        Route::delete('/wisata/{destination}/galeri/{image}', [PengelolaDestinationController::class, 'deleteImage'])->name('destinations.images.destroy');

        Route::get('/pemesanan', [PengelolaBookingController::class, 'index'])->name('bookings.index');
        Route::get('/pemesanan/{booking:booking_code}', [PengelolaBookingController::class, 'show'])->name('bookings.show');
    });

// Panel Admin
Route::middleware(['auth', 'active', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('pengguna', AdminUserController::class)
            ->names('users')
            ->parameters(['pengguna' => 'user'])
            ->except(['show']);

        Route::get('/role-permission', [AdminRoleController::class, 'index'])->name('roles.index');
        Route::put('/role-permission/{role}', [AdminRoleController::class, 'updatePermissions'])->name('roles.update');

        Route::resource('kategori', AdminCategoryController::class)
            ->names('categories')
            ->parameters(['kategori' => 'category'])
            ->except(['show']);

        Route::resource('provinsi', AdminProvinceController::class)
            ->names('provinces')
            ->parameters(['provinsi' => 'province'])
            ->only(['index', 'edit', 'update']);

        Route::resource('wisata', AdminDestinationController::class)
            ->names('destinations')
            ->parameters(['wisata' => 'destination'])
            ->except(['show']);
        Route::delete('/wisata/{destination}/galeri/{image}', [AdminDestinationController::class, 'deleteImage'])->name('destinations.images.destroy');

        Route::get('/pemesanan', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::get('/pemesanan/{booking:booking_code}', [AdminBookingController::class, 'show'])->name('bookings.show');
        Route::post('/pemesanan/{booking:booking_code}/batal', [AdminBookingController::class, 'cancel'])->name('bookings.cancel');

        Route::get('/pembayaran', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::get('/pembayaran/{payment}', [AdminPaymentController::class, 'show'])->name('payments.show');
        Route::post('/pembayaran/{payment}/setujui', [AdminPaymentController::class, 'approve'])->name('payments.approve');
        Route::post('/pembayaran/{payment}/tolak', [AdminPaymentController::class, 'reject'])->name('payments.reject');

        Route::get('/laporan', [AdminReportController::class, 'index'])->name('reports.index');
        Route::get('/laporan/export', [AdminReportController::class, 'exportCsv'])->name('reports.export');

        Route::get('/pengaturan', [AdminSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/pengaturan', [AdminSettingController::class, 'update'])->name('settings.update');
    });
