<?php

use App\Http\Controllers\API\Auth\AuthController;
use App\Http\Controllers\API\Auth\SocialAuthController;
use App\Http\Controllers\API\Booking\BookingController;
use App\Http\Controllers\API\Guide\GuideActivityController;
use App\Http\Controllers\API\Guide\GuideController;
use App\Http\Controllers\API\Lookup\LookupController;
use App\Http\Controllers\API\Payment\PaymentController;
use Illuminate\Support\Facades\Route;

/**
 * Auth APIs.
 */
Route::group(['prefix' => 'auth'], function () {
    // public routes
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login'])->middleware('throttle:5,1');
    Route::post('verify-otp', [AuthController::class, 'verifyOtp'])->middleware('throttle:5,1');
    Route::post('resend-otp', [AuthController::class, 'resendOtp'])->middleware('throttle:3,1');
    Route::post('forgot-password', [AuthController::class, 'forgotPassword'])->middleware('throttle:3,1');
    Route::post('reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:5,1');
    Route::post('social-login/{provider}', [SocialAuthController::class, 'socialLogin']);
    Route::post('refresh-token', [AuthController::class, 'refreshToken']);

    // protected routes
    Route::group(['middleware' => 'auth:api'], function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::get('me', [AuthController::class, 'me']);
        Route::post('update-profile', [AuthController::class, 'updateProfile']);
        Route::post('change-password', [AuthController::class, 'changePassword']);
        Route::get('settings/list', [AuthController::class, 'listSettings']);
        Route::post('settings/update', [AuthController::class, 'updateSettings']);
    });
});

/**
 * Lookup APIs
 */
Route::get('lookups/{type}', [LookupController::class, 'index'])->middleware('auth:api');

/**
 * Guide APIs.
 */
Route::group(['prefix' => 'guides', 'middleware' => 'auth:api'], function () {
    Route::get('list', [GuideController::class, 'index']);
    
    // guide apps
    Route::post('apps/store', [GuideController::class, 'storeApp']);
    Route::post('apps/update/{guideAppId}', [GuideController::class, 'updateApp']);
    Route::get('apps/list', [GuideController::class, 'listMyApps']);
    Route::get('apps/last-pending', [GuideController::class, 'lastPendingApp']);
    Route::get('apps/show/{guideAppId}', [GuideController::class, 'showApp']);
    Route::delete('apps/destroy/{guideAppId}', [GuideController::class, 'destroyApp']);
});

/**
 * Guide Activities APIs.
 */
Route::group(['prefix' => 'guide-activities', 'middleware' => 'auth:api'], function () {
    Route::get('list', [GuideActivityController::class, 'index']);
    Route::post('store', [GuideActivityController::class, 'store']);
    Route::post('update/{guideActivityId}', [GuideActivityController::class, 'update']);
    Route::delete('destroy/{guideActivityId}', [GuideActivityController::class, 'destroy']);
});

/**
 * Booking APIs.
 */
Route::group(['prefix' => 'bookings', 'middleware' => 'auth:api'], function () {
    Route::get('list', [BookingController::class, 'index']);
    Route::post('activity/store', [BookingController::class, 'storeActivityBooking']);
    Route::post('guide-activity/store', [BookingController::class, 'storeGuideActivityBooking']);
    Route::post('pois/nearby', [BookingController::class, 'nearbyPois']);
    Route::get('pois/filter', [BookingController::class, 'filterPoisByCategory']);
});

/**
 * Payment APIs.
 */
Route::group(['prefix' => 'payment'], function () {
    Route::post('create', [PaymentController::class, 'create'])->middleware('auth:api');
    Route::any('callback', [PaymentController::class, 'paymentCallback']);
    Route::get('payment-return', [PaymentController::class, 'paymentReturn']);
});
