<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\Admin\AdminReportController;

// Controller untuk Admin (Superadmin)
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\RoomManagementController;
use App\Http\Controllers\Admin\ReservationController as AdminReservationController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\ChargeSettingController;

// Controller untuk Staff (Front Office)
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Staff\ReservationController as StaffReservationController;
use App\Http\Controllers\Staff\RoomStatusController;
use App\Http\Controllers\Staff\BookingController as StaffBookingController;
use App\Http\Controllers\Staff\CustomerController as StaffCustomerController;
use App\Http\Controllers\Staff\ReportController as StaffReportController;

// Controller untuk House Keeping
use App\Http\Controllers\HouseKeeping\DashboardController as HKDashboardController;
use App\Http\Controllers\HouseKeeping\CleaningController;
use App\Http\Controllers\HouseKeeping\LaundryController;
use App\Http\Controllers\HouseKeeping\ReportController as HKReportController;

// Controller untuk F&B
use App\Http\Controllers\FoodBeverage\DashboardController as FBDashboardController;
use App\Http\Controllers\FoodBeverage\BreakfastController;
use App\Http\Controllers\FoodBeverage\ReportController as FBReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ============================================
// RUTE PUBLIK (Tidak perlu login)
// ============================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{room}', [RoomController::class, 'show'])->name('rooms.show');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact/submit', [HomeController::class, 'handleContactForm'])->name('contact.submit');

// ============================================
// RUTE UNTUK CUSTOMER (User biasa)
// ============================================
Route::middleware(['auth'])->group(function () {
    // Centralized route for dynamic dashboard redirection
    Route::get('/dashboard', function () {
        return redirect(auth()->user()->dashboardUrl());
    })->name('dashboard');

    // Booking dari customer (jika diperbolehkan)
    Route::post('/reservations/{room}', [ReservationController::class, 'store'])->name('reservations.store');
    Route::get('/reservations/success/{reservation}', [ReservationController::class, 'success'])->name('reservations.success');

    // Dashboard user
    Route::prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });
});

// ============================================
// RUTE UNTUK SUPERADMIN (Admin)
// ============================================
    Route::middleware(['auth', 'role:superadmin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Manajemen Kamar (CRUD lengkap)
    Route::resource('rooms', RoomManagementController::class);

    // Manajemen Reservasi (semua reservasi)
    Route::get('/reservations', [AdminReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/{reservation}', [AdminReservationController::class, 'show'])->name('reservations.show');

    // Manajemen Pengguna & Staff
    Route::get('/users', [UserManagementController::class, 'listUsers'])->name('users.index');
    Route::get('/staff', [UserManagementController::class, 'listStaff'])->name('staff.index');
    Route::get('/staff/create', [UserManagementController::class, 'createStaff'])->name('staff.create');
    Route::post('/staff', [UserManagementController::class, 'storeStaff'])->name('staff.store');
    Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
    Route::get('/users/{user}/edit-role', [UserManagementController::class, 'editRole'])->name('users.editRole');
    Route::patch('/users/{user}/update-role', [UserManagementController::class, 'updateRole'])->name('users.updateRole');

    // Laporan Semua Departemen (hanya superadmin)
    Route::get('/reports/fo', [AdminReportController::class, 'fo'])->name('reports.fo');
    Route::get('/reports/hk', [AdminReportController::class, 'hk'])->name('reports.hk');
    Route::get('/reports/fb', [AdminReportController::class, 'fb'])->name('reports.fb');

    // Pengaturan Tarif Denda & Kebijakan (editable oleh Superadmin)
    Route::get('/charge-settings', [ChargeSettingController::class, 'index'])->name('charge-settings.index');
    Route::put('/charge-settings/{chargeSetting}', [ChargeSettingController::class, 'update'])->name('charge-settings.update');
});

// ============================================
// RUTE UNTUK FRONT OFFICE (Staff)
// ============================================
    Route::middleware(['auth', 'role:front_office'])->prefix('staff')->name('staff.')->group(function () {
    // Dashboard FO
    Route::get('/dashboard', [StaffDashboardController::class, 'index'])->name('dashboard');

    // Manajemen Booking (Check-in / Check-out)
    Route::get('/bookings', [StaffBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/create', [StaffBookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings', [StaffBookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}', [StaffBookingController::class, 'show'])->name('bookings.show');

    // Tanda tangan digital (disimpan saat check-in) & struk pembayaran (setelah check-out)
    Route::post('/bookings/{booking}/signature', [StaffBookingController::class, 'saveSignature'])->name('bookings.signature');
    Route::get('/bookings/{booking}/receipt', [StaffBookingController::class, 'receipt'])->name('bookings.receipt');

    // Check-out dua langkah: (1) mulai check-out -> kirim ke HK, (3) finalisasi pembayaran
    Route::put('/bookings/{booking}/initiate-checkout', [StaffBookingController::class, 'initiateCheckout'])->name('bookings.initiateCheckout');
    Route::put('/bookings/{booking}/finalize', [StaffBookingController::class, 'finalize'])->name('bookings.finalize');

    // Kelola denda pada tagihan tamu (tambah / ubah / batalkan)
    Route::post('/bookings/{booking}/charges', [StaffBookingController::class, 'storeCharge'])->name('bookings.charges.store');
    Route::put('/bookings/{booking}/charges/{charge}', [StaffBookingController::class, 'updateCharge'])->name('bookings.charges.update');
    Route::delete('/bookings/{booking}/charges/{charge}', [StaffBookingController::class, 'destroyCharge'])->name('bookings.charges.destroy');

    // Permintaan layanan laundry (dikirim ke Housekeeping)
    Route::post('/bookings/{booking}/laundry', [StaffBookingController::class, 'storeLaundry'])->name('bookings.laundry.store');

    // Manajemen Customer
    Route::resource('customers', StaffCustomerController::class)->except(['show']);

    // Manajemen Kamar (hanya lihat, memakai layout staff)
    Route::get('/rooms', [\App\Http\Controllers\Staff\RoomController::class, 'index'])->name('rooms.index');

    // Status Kamar (untuk lihat ketersediaan)
    Route::get('/room-status', [RoomStatusController::class, 'index'])->name('room-status.index');

    // Reservasi (untuk keperluan staff)
    Route::get('/reservations', [StaffReservationController::class, 'index'])->name('reservations.index');
    Route::get('/reservations/{reservation}', [StaffReservationController::class, 'show'])->name('reservations.show');
    Route::patch('/reservations/{reservation}/update-status', [StaffReservationController::class, 'updateStatus'])->name('reservations.updateStatus');

    // Check-in dari reservasi online (Confirmed -> Booking checked_in)
    Route::get('/reservations/{reservation}/check-in', [StaffReservationController::class, 'showCheckInForm'])->name('reservations.checkInForm');
    Route::post('/reservations/{reservation}/check-in', [StaffReservationController::class, 'checkIn'])->name('reservations.checkIn');

    // Laporan Harian FO
    Route::get('/reports/daily', [StaffReportController::class, 'daily'])->name('reports.daily');
});

// ============================================
// RUTE UNTUK HOUSE KEEPING
// ============================================
Route::middleware(['auth', 'role:house_keeping'])->prefix('hk')->name('hk.')->group(function () {
    // Dashboard HK
   Route::get('/dashboard', [HKDashboardController::class, 'index'])->name('dashboard');

    // Tugas Pembersihan
    Route::get('/cleaning', [CleaningController::class, 'index'])->name('cleaning.index');
    Route::put('/cleaning/{task}/complete', [CleaningController::class, 'complete'])->name('cleaning.complete');

    // Layanan Laundry (antrean dari FO)
    Route::get('/laundry', [LaundryController::class, 'index'])->name('laundry.index');
    Route::put('/laundry/{laundry}/status', [LaundryController::class, 'updateStatus'])->name('laundry.updateStatus');

    // Laporan Harian HK
    Route::get('/reports/daily', [HKReportController::class, 'daily'])->name('reports.daily');
});

// ============================================
// RUTE UNTUK F&B (Food & Beverage)
// ============================================
Route::middleware(['auth', 'role:fb'])->prefix('fb')->name('fb.')->group(function () {
    // Dashboard F&B
    Route::get('/dashboard', [FBDashboardController::class, 'index'])->name('dashboard');

    // Manajemen Breakfast
    Route::get('/breakfast', [BreakfastController::class, 'index'])->name('breakfast.index');
    Route::put('/breakfast/{breakfast}/prepare', [BreakfastController::class, 'prepare'])->name('breakfast.prepare');

    // Laporan Harian F&B
    Route::get('/reports/daily', [FBReportController::class, 'daily'])->name('reports.daily');
});

// ============================================
// FILE AUTH (dari Breeze) - JANGAN DIHAPUS
// ============================================
require __DIR__.'/auth.php';
