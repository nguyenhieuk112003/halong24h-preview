<?php

use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RoomController;
use App\Http\Controllers\Admin\RoomImageController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CruiseController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\CarouselController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ImageUploadController;
use App\Http\Controllers\Admin\TranslateController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Rooms
    Route::resource('rooms', RoomController::class)->except(['show']);
    Route::patch('rooms/{room}/toggle-status', [RoomController::class, 'toggleStatus'])->name('rooms.toggle-status');
    Route::post('rooms/{room}/images', [RoomImageController::class, 'store'])->name('rooms.images.store');
    Route::patch('rooms/{room}/images/reorder', [RoomImageController::class, 'reorder'])->name('rooms.images.reorder');
    Route::delete('rooms/{room}/images/{image}', [RoomImageController::class, 'destroy'])->name('rooms.images.destroy');
    Route::patch('rooms/{room}/images/{image}/thumb', [RoomImageController::class, 'setThumb'])->name('rooms.images.set-thumb');

    // Bookings
    Route::get('bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('bookings/new', [BookingController::class, 'newBookings'])->name('bookings.new');
    Route::get('bookings/refunds', [BookingController::class, 'refunds'])->name('bookings.refunds');
    Route::get('bookings/{booking}', [BookingController::class, 'show'])->name('bookings.show');
    Route::patch('bookings/{booking}/confirm', [BookingController::class, 'confirm'])->name('bookings.confirm');
    Route::patch('bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');

    // Cruises
    Route::resource('cruises', CruiseController::class)->except(['show']);
    Route::patch('cruises/{cruise}/toggle-status', [CruiseController::class, 'toggleStatus'])->name('cruises.toggle-status');

    // Tourist Services
    Route::resource('services', ServiceController::class)->except(['show']);

    // Carousels
    Route::patch('carousels/update-order', [CarouselController::class, 'updateOrder'])->name('carousels.update-order');
    Route::resource('carousels', CarouselController::class)->except(['show']);

    // Users
    Route::get('users', [UserController::class, 'index'])->name('users.index');
    Route::get('users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');

    // Reviews
    Route::get('reviews', [ReviewController::class, 'index'])->name('reviews.index');
    Route::patch('reviews/{review}/approve', [ReviewController::class, 'approve'])->name('reviews.approve');
    Route::delete('reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Messages
    Route::get('messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [MessageController::class, 'show'])->name('messages.show');
    Route::delete('messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

    // Blog
    Route::resource('blog', BlogController::class)->except(['show']);
    Route::patch('blog/{blog}/toggle-publish', [BlogController::class, 'togglePublish'])->name('blog.toggle-publish');

    // Settings
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

    // Translation
    Route::post('translate', [TranslateController::class, 'translate'])->name('translate');
    Route::post('translate/batch', [TranslateController::class, 'translateBatch'])->name('translate.batch');

    // Image Upload (generic — for carousel, services, blog, etc.)
    Route::post('upload-image', [ImageUploadController::class, 'store'])->name('upload-image');
});
