<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\WellnessArticleController;
use App\Http\Controllers\Api\WellnessServiceController;
use App\Http\Controllers\Api\ServiceBookingController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::post('/register', [AuthController::class, 'register']);
Route::match(['get', 'post'], '/login', [AuthController::class, 'login'])->name('login');

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (JWT)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:api')->group(function () {

    // auth
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // articles
    Route::prefix('dashboard')->group(function () {
        Route::get('/articles', [WellnessArticleController::class, 'index']);
        Route::post('/articles', [WellnessArticleController::class, 'store']);
        Route::get('/articles/{slug}', [WellnessArticleController::class, 'show']);
        Route::put('/articles/{slug}', [WellnessArticleController::class, 'update']);
        Route::delete('/articles/{slug}', [WellnessArticleController::class, 'destroy']);
    });

    // services
    Route::get('/services', [WellnessServiceController::class, 'index']);

    // bookings
    Route::post('/bookings', [ServiceBookingController::class, 'store']);
});
