<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PlaceController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\BookingController;

// Test API
Route::get('/test', function () {
    return response()->json(['status' => 'API OK']);
});

// Auth Routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/update-password', [AuthController::class, 'updatePassword']);
Route::post('/update-profile', [AuthController::class, 'updateProfile']);
Route::post('/upload-avatar',   [AuthController::class, 'uploadAvatar']);

// Place Routes
Route::get('/places', [PlaceController::class, 'index']);
Route::get('/places/{id}', [PlaceController::class, 'show']);
Route::get('/places/{id}/products', [PlaceController::class, 'products']);

Route::post('/places', [PlaceController::class, 'store']);        // create cafe/resto
Route::put('/places/{id}', [PlaceController::class, 'update']);   // update cafe/resto
Route::delete('/places/{id}', [PlaceController::class, 'destroy']); // delete cafe/resto

// Product Routes
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::post('/products', [ProductController::class, 'store']);      // ✅ create
Route::put('/products/{id}', [ProductController::class, 'update']); // ✅ update
Route::delete('/products/{id}', [ProductController::class, 'destroy']); // ✅ delete


Route::get('/bookings', [BookingController::class, 'index']);
Route::post('/bookings', [BookingController::class, 'store']);