<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\ContentController;
use App\Http\Controllers\Api\EnquiryController;
use App\Http\Controllers\Api\ProfileController;
use Illuminate\Support\Facades\Route;

/*
| All routes here are prefixed with /api (e.g. GET http://localhost:8000/api/treks).
*/

// ---- Public content ----------------------------------------------------------
Route::get('/home', [ContentController::class, 'home']);
Route::get('/site-settings', [ContentController::class, 'siteSettings']);
Route::get('/treks', [ContentController::class, 'treks']);
Route::get('/treks/{slug}', [ContentController::class, 'trek']);
Route::get('/categories', [ContentController::class, 'categories']);
Route::get('/categories/{slug}', [ContentController::class, 'category']);
Route::get('/regions', [ContentController::class, 'regions']);
Route::get('/regions/{slug}', [ContentController::class, 'region']);
Route::get('/search', [ContentController::class, 'search'])->middleware('throttle:60,1');
Route::get('/tours', [ContentController::class, 'tours']);
Route::get('/activities', [ContentController::class, 'activities']);
Route::get('/destinations', [ContentController::class, 'destinations']);
Route::get('/guides', [ContentController::class, 'guides']);
Route::get('/posts', [ContentController::class, 'posts']);
Route::get('/posts/{slug}', [ContentController::class, 'post']);
Route::get('/testimonials', [ContentController::class, 'testimonials']);
Route::get('/faqs', [ContentController::class, 'faqs']);
Route::get('/pages', [ContentController::class, 'pages']);
Route::get('/pages/{slug}', [ContentController::class, 'page']);

// ---- Forms (guests allowed; linked to the user if a token is sent) -------------
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/contact', [EnquiryController::class, 'contact']);
    Route::post('/trip-requests', [EnquiryController::class, 'tripRequest']);
    Route::post('/reviews', [EnquiryController::class, 'review']);
    Route::post('/bookings', [BookingController::class, 'store']);
});

// ---- Auth ------------------------------------------------------------------------
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// ---- Logged-in user ----------------------------------------------------------------
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/user', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/profile/avatar', [ProfileController::class, 'avatar']);
    Route::put('/profile/password', [ProfileController::class, 'password']);

    Route::get('/my/bookings', [BookingController::class, 'index']);
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel']);

    Route::get('/my/trip-requests', [EnquiryController::class, 'myTripRequests']);
});
