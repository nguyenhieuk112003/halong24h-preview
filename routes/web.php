<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Guest\HomeController;
use App\Http\Controllers\Guest\RoomController;
use App\Http\Controllers\Guest\CruiseController;
use App\Http\Controllers\Guest\BookingController;
use App\Http\Controllers\Guest\BlogController;
use App\Http\Controllers\Guest\ContactController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// Rooms
Route::get('/rooms', [RoomController::class, 'index'])->name('rooms.index');
Route::get('/rooms/{room:slug}', [RoomController::class, 'show'])->name('rooms.show');

// Cruises
Route::get('/cruises', [CruiseController::class, 'index'])->name('cruises.index');
Route::get('/cruises/{cruise:slug}', [CruiseController::class, 'show'])->name('cruises.show');

// Booking
Route::get('/booking/confirm/{room}', [BookingController::class, 'confirm'])->name('booking.confirm');
Route::post('/booking/check-availability', [BookingController::class, 'checkAvailability'])->name('booking.check')->middleware('throttle:booking');
Route::post('/booking/store', [BookingController::class, 'store'])->name('booking.store')->middleware('throttle:booking');
Route::get('/booking/success', [BookingController::class, 'success'])->name('booking.success');

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:login');
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Blog
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{blog:slug}', [BlogController::class, 'show'])->name('blog.show');

// Static pages
Route::get('/contact', fn() => \Inertia\Inertia::render('Contact'))->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:contact');
Route::get('/services', function () {
    $services = \App\Models\TouristService::where('is_active', true)->orderBy('sort_order')->get();
    return \Inertia\Inertia::render('Services/Index', ['services' => $services]);
})->name('services.index');
