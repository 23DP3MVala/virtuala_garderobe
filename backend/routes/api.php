<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ClothingController;
use App\Http\Controllers\OutfitController;
use App\Http\Controllers\CalendarEntryController;

Route::middleware('throttle:10,1')->post('/register', [AuthController::class, 'register']);
Route::middleware('throttle:5,1')->post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/clothes', [ClothingController::class, 'index']);
    Route::post('/clothes', [ClothingController::class, 'store']);
    Route::delete('/clothes/{clothing}', [ClothingController::class, 'destroy']);
    Route::get('/outfits', [OutfitController::class, 'index']);
    Route::post('/outfits', [OutfitController::class, 'store']);
    Route::delete('/outfits/{outfit}', [OutfitController::class, 'destroy']);
    Route::get('/calendar-entries', [CalendarEntryController::class, 'index']);
    Route::get('/calendar-entries/all', [CalendarEntryController::class, 'all']);
    Route::post('/calendar-entries', [CalendarEntryController::class, 'store']);
});

Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->group(function () {
    Route::get('/users', [UserController::class, 'index']);
    Route::delete('/users/{user}', [UserController::class, 'destroy']);
    Route::patch('/users/{user}/make-admin', [UserController::class, 'makeAdmin']);
});

Route::get('/test', function () {
    return response()->json([
        'message' => 'Laravel API strādā'
    ]);
});