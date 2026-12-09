<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AdminRentalContractController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

// Đăng nhập
Route::get('/', [AuthController::class, 'showLogin'])->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.store');

// Đăng ký
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');

// Quên mật khẩu
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
Route::post('/forgot-password', [AuthController::class, 'verifyForgotPassword'])->name('password.verify');
Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update.guest');

// Đăng xuất
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dịch vụ & Giới thiệu
Route::get('/services', [CustomerController::class, 'services'])->name('services');

// AI Chatbot Tư Vấn
Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot.index');
Route::post('/chatbot/send', [ChatbotController::class, 'sendMessage'])->name('chatbot.send');
Route::get('/chatbot/history', [ChatbotController::class, 'history'])->name('chatbot.history');
Route::post('/chatbot/clear', [ChatbotController::class, 'clearHistory'])->name('chatbot.clear');

/*
|--------------------------------------------------------------------------
| Customer
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:customer'])
    ->prefix('customer')
    ->name('customer.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [CustomerController::class, 'dashboard'])
            ->name('dashboard');

        // Tìm xe & lọc xe
        Route::get('/vehicles/search', [CustomerController::class, 'searchVehicles'])
            ->name('vehicles.search');

        // Chi tiết xe
        Route::get('/vehicles/{vehicle}', [CustomerController::class, 'showVehicle'])
            ->name('vehicles.show');

        // Trang đặt xe
        Route::get('/vehicles/{vehicle}/booking', [CustomerController::class, 'createBooking'])
            ->name('vehicles.booking');

        // Lưu đặt xe
        Route::post('/bookings', [CustomerController::class, 'storeBooking'])
            ->name('bookings.store');

        // Lịch sử thuê xe
        Route::get('/rentals', [CustomerController::class, 'rentals'])
            ->name('rentals');

        // Xem chi tiết hợp đồng của khách
        Route::get('/rentals/{rentalContract}', [CustomerController::class, 'showRental'])
            ->name('rentals.show');

        // Hủy đặt xe (khi đang pending)
        Route::post('/rentals/{rentalContract}/cancel', [CustomerController::class, 'cancelRental'])
            ->name('rentals.cancel');

        // Thông tin tài khoản
        Route::get('/profile', [CustomerController::class, 'profile'])
            ->name('profile');

        Route::put('/profile', [CustomerController::class, 'updateProfile'])
            ->name('profile.update');

        Route::put('/password', [CustomerController::class, 'updatePassword'])
            ->name('password.update');
    });

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Trang chủ Admin (giao diện showroom giống khách hàng)
        Route::get('/home', [DashboardController::class, 'home'])
            ->name('home');

        // Bảng thống kê
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Quản lý xe
        Route::get('vehicles/sample-json', [VehicleController::class, 'sampleJson'])
            ->name('vehicles.sample-json');
        Route::post('vehicles/import-json', [VehicleController::class, 'importJson'])
            ->name('vehicles.import-json');
        Route::resource('vehicles', VehicleController::class);

        // Quản lý hợp đồng
        Route::get('rental-contracts', [AdminRentalContractController::class, 'index'])
            ->name('rental-contracts.index');

        Route::get('rental-contracts/{rentalContract}', [AdminRentalContractController::class, 'show'])
            ->name('rental-contracts.show');

        Route::patch('rental-contracts/{rentalContract}/confirm', [AdminRentalContractController::class, 'confirm'])
            ->name('rental-contracts.confirm');

        Route::patch('rental-contracts/{rentalContract}/cancel', [AdminRentalContractController::class, 'cancel'])
            ->name('rental-contracts.cancel');

        Route::patch('rental-contracts/{rentalContract}/complete', [AdminRentalContractController::class, 'complete'])
            ->name('rental-contracts.complete');

        // Cập nhật trạng thái thanh toán
        Route::patch('rental-contracts/{rentalContract}/payment', [AdminRentalContractController::class, 'updatePayment'])
            ->name('rental-contracts.payment.update');

        // Quản lý người dùng
        Route::resource('users', AdminUserController::class)->except(['create', 'store', 'show']);
    });
