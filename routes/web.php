<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ListingController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/listings', [HomeController::class, 'listings'])->name('listings');
Route::get('/listing/{id}', [HomeController::class, 'showListing'])->name('listing.show');

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// User Dashboard Routes
Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
Route::get('/profile', [UserController::class, 'profile'])->name('profile');
Route::post('/profile', [UserController::class, 'updateProfile'])->name('profile.update');

// Creator Routes
Route::get('/creator/listings', [ListingController::class, 'index'])->name('creator.listings');
Route::get('/creator/listings/create', [ListingController::class, 'create'])->name('creator.listings.create');
Route::post('/creator/listings', [ListingController::class, 'store'])->name('creator.listings.store');
Route::get('/creator/listings/{id}', [ListingController::class, 'show'])->name('creator.listings.show');
Route::get('/creator/listings/{id}/edit', [ListingController::class, 'edit'])->name('creator.listings.edit');
Route::put('/creator/listings/{id}', [ListingController::class, 'update'])->name('creator.listings.update');

// Booking Routes
Route::get('/booking/{listing_id}', [BookingController::class, 'show'])->name('booking.show');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/bookings', [BookingController::class, 'index'])->name('bookings');
Route::get('/booking/{id}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');

// Payment Routes
Route::post('/payment/razorpay', [PaymentController::class, 'razorpay'])->name('payment.razorpay');
Route::post('/payment/stripe', [PaymentController::class, 'stripe'])->name('payment.stripe');
Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');

// SuperAdmin Routes
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
Route::get('/admin/listings', [AdminController::class, 'listings'])->name('admin.listings');
Route::get('/admin/bookings', [AdminController::class, 'bookings'])->name('admin.bookings');
Route::get('/admin/payments', [AdminController::class, 'payments'])->name('admin.payments');
Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');