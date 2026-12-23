<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\PublicStorageController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/admin');
Route::get('/storage/{path}', [PublicStorageController::class, 'show'])
    ->where('path', '.*')
    ->name('storage.public');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [Admin\AuthController::class, 'login'])->middleware('throttle:10,1');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::post('/logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::get('/', Admin\DashboardController::class)->name('dashboard');
        Route::get('/settings', [Admin\SiteSettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [Admin\SiteSettingController::class, 'update'])->name('settings.update');
        Route::get('/menus', [Admin\SiteMenuController::class, 'edit'])->name('menus.edit');
        Route::put('/menus', [Admin\SiteMenuController::class, 'update'])->name('menus.update');
        Route::post('/content-images', [Admin\ContentImageController::class, 'store'])->name('content-images.store');

        // Website content
        Route::resource('hero-slides', Admin\HeroSlideController::class)->except('show');
        Route::resource('associations', Admin\AssociationController::class)->except('show');
        Route::resource('categories', Admin\CategoryController::class)->except('show');
        Route::resource('treks', Admin\TrekController::class)->except('show');
        Route::resource('regions', Admin\RegionController::class)->except('show');
        Route::resource('tours', Admin\TourController::class)->except('show');
        Route::resource('activities', Admin\ActivityController::class)->except('show');
        Route::resource('destinations', Admin\DestinationController::class)->except('show');
        Route::resource('guides', Admin\GuideController::class)->except('show');
        Route::resource('posts', Admin\PostController::class)->except('show');
        Route::resource('testimonials', Admin\TestimonialController::class)->except('show');
        Route::patch('testimonials/{testimonial}/approve', [Admin\TestimonialController::class, 'approve'])->name('testimonials.approve');
        Route::resource('faqs', Admin\FaqController::class)->except('show');
        Route::resource('pages', Admin\PageController::class)->except('show');

        // Customers
        Route::resource('bookings', Admin\BookingController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::resource('trip-requests', Admin\TripRequestController::class)->only(['index', 'show', 'update', 'destroy']);
        Route::resource('messages', Admin\MessageController::class)->only(['index', 'show', 'destroy']);
        Route::resource('users', Admin\UserController::class)->only(['index', 'show', 'update', 'destroy']);
    });
});
