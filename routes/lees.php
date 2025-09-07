<?php

/*
|--------------------------------------------------------------------------
| Lees Video Routes - Centralized Mode
|--------------------------------------------------------------------------
|
| These routes handle the Lees video functionality in centralized mode.
| All federation features are disabled.
|
*/

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LeesController;

// Lees API Routes
Route::group(['prefix' => 'api/lees', 'middleware' => ['auth:api']], function () {
    
    // Video Management
    Route::post('/upload', [LeesController::class, 'uploadVideo']);
    Route::delete('/video', [LeesController::class, 'deleteVideo']);
    Route::get('/video/{id}', [LeesController::class, 'getVideo']);
    
    // Feed and Discovery
    Route::get('/feed', [LeesController::class, 'getFeed']);
    Route::get('/user/{userId}/videos', [LeesController::class, 'userVideos']);
    
    // Interactions
    Route::post('/like', [LeesController::class, 'likeVideo']);
    Route::post('/comment', [LeesController::class, 'commentVideo']);
    Route::post('/share', [LeesController::class, 'shareVideo']);
    Route::post('/view', [LeesController::class, 'recordView']);
    
});

// Lees Web Routes
Route::group(['prefix' => 'lees', 'middleware' => ['auth']], function () {
    
    // Main Lees interface
    Route::get('/', [LeesController::class, 'index'])->name('lees.index');
    Route::get('/upload', [LeesController::class, 'uploadForm'])->name('lees.upload');
    Route::get('/video/{id}', [LeesController::class, 'showVideo'])->name('lees.video');
    Route::get('/user/{username}', [LeesController::class, 'userProfile'])->name('lees.user');
    
});

// Public Lees Routes (no auth required)
Route::group(['prefix' => 'lees/public'], function () {
    
    // Public video viewing
    Route::get('/video/{id}', [LeesController::class, 'publicVideo'])->name('lees.public.video');
    Route::get('/embed/{id}', [LeesController::class, 'embedVideo'])->name('lees.embed');
    
});