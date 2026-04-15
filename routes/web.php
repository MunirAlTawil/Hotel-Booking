<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/hotels', [HomeController::class, 'hotels'])->name('hotels.index');
Route::get('/hotels/{id}', [HomeController::class, 'showHotel'])->name('hotels.show');
Route::get('/hotels/{hotelId}/rooms/{roomId}', [HomeController::class, 'showRoom'])->name('rooms.show');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Booking Routes (Public but requires auth)
Route::middleware('auth')->group(function () {
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{id}/pdf', [BookingController::class, 'pdf'])->name('bookings.pdf');
});

// Admin Routes
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::post('/users/{id}/ban', [AdminController::class, 'banUser'])->name('users.ban');
    Route::post('/users/{id}/unban', [AdminController::class, 'unbanUser'])->name('users.unban');
    Route::get('/hotels', [AdminController::class, 'hotels'])->name('hotels');
    Route::get('/hotels/{id}', [AdminController::class, 'showHotel'])->name('hotels.show');
    Route::get('/hotels/{id}/edit', [AdminController::class, 'editHotel'])->name('hotels.edit');
    Route::post('/hotels/{id}', [AdminController::class, 'updateHotel'])->name('hotels.update');
    Route::delete('/hotels/{id}', [AdminController::class, 'deleteHotel'])->name('hotels.delete');
    Route::post('/hotels/{id}/ban', [AdminController::class, 'banHotel'])->name('hotels.ban');
    Route::post('/hotels/{id}/unban', [AdminController::class, 'unbanHotel'])->name('hotels.unban');
    Route::get('/hotels/{hotelId}/rooms/create', [AdminController::class, 'createRoom'])->name('hotels.rooms.create');
    Route::post('/hotels/{hotelId}/rooms', [AdminController::class, 'storeRoom'])->name('hotels.rooms.store');
    Route::get('/hotels/{hotelId}/rooms/{roomId}', [AdminController::class, 'showRoom'])->name('hotels.rooms.show');
    Route::get('/hotels/{hotelId}/rooms/{roomId}/edit', [AdminController::class, 'editRoom'])->name('hotels.rooms.edit');
    Route::post('/hotels/{hotelId}/rooms/{roomId}', [AdminController::class, 'updateRoom'])->name('hotels.rooms.update');
    Route::delete('/hotels/{hotelId}/rooms/{roomId}', [AdminController::class, 'deleteRoom'])->name('hotels.rooms.delete');
    Route::get('/rooms', [AdminController::class, 'rooms'])->name('rooms');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    Route::get('/bookings', [AdminController::class, 'bookings'])->name('bookings');
});

// Hotel Routes
Route::middleware(['auth'])->prefix('hotel')->name('hotel.')->group(function () {
    Route::get('/dashboard', [HotelController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile/create', [HotelController::class, 'showProfileCreate'])->name('profile.create');
    Route::post('/profile/create', [HotelController::class, 'createProfile'])->name('profile.store');
    Route::get('/profile/edit', [HotelController::class, 'showProfileEdit'])->name('profile.edit');
    Route::post('/profile/edit', [HotelController::class, 'updateProfile'])->name('profile.update');
    Route::get('/rooms', [HotelController::class, 'rooms'])->name('rooms');
    Route::get('/rooms/create', [HotelController::class, 'createRoom'])->name('rooms.create');
    Route::post('/rooms', [HotelController::class, 'storeRoom'])->name('rooms.store');
    Route::get('/rooms/{id}/edit', [HotelController::class, 'editRoom'])->name('rooms.edit');
    Route::post('/rooms/{id}', [HotelController::class, 'updateRoom'])->name('rooms.update');
    Route::delete('/rooms/{id}', [HotelController::class, 'deleteRoom'])->name('rooms.delete');
    Route::get('/bookings', [HotelController::class, 'bookings'])->name('bookings');
    Route::post('/bookings/{id}/approve', [HotelController::class, 'approveBooking'])->name('bookings.approve');
    Route::post('/bookings/{id}/reject', [HotelController::class, 'rejectBooking'])->name('bookings.reject');
    Route::get('/financial-reports', [HotelController::class, 'financialReports'])->name('financial-reports');
});

// User Routes
Route::middleware(['auth'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
    Route::get('/bookings', [UserController::class, 'bookings'])->name('bookings');
    Route::get('/bookings/{id}', [UserController::class, 'showBooking'])->name('bookings.show');
    Route::get('/notifications', [UserController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/{id}/read', [UserController::class, 'markNotificationAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [UserController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::get('/profile', [UserController::class, 'profile'])->name('profile');
    Route::post('/profile', [UserController::class, 'updateProfile'])->name('profile.update');
});
