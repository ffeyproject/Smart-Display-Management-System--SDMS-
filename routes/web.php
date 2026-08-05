<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SignagePlayerController;

// Public Player Route
Route::get('/player', [SignagePlayerController::class, 'index'])->name('player.index');
Route::get('/api/v1/player/config', [SignagePlayerController::class, 'getConfig'])->name('api.player.config');
Route::post('/api/v1/player/register', [SignagePlayerController::class, 'registerDevice'])->name('api.player.register');

// Redirect root to dashboard/login
Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

// Admin Authentication Routes
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Protected Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Media Manager
    Route::get('/media', [AdminController::class, 'mediaIndex'])->name('media.index');
    Route::post('/media', [AdminController::class, 'mediaStore'])->name('media.store');
    Route::put('/media/{media}', [AdminController::class, 'mediaUpdate'])->name('media.update');
    Route::delete('/media/{media}', [AdminController::class, 'mediaDestroy'])->name('media.destroy');

    // Product Showcase
    Route::get('/products', [AdminController::class, 'productIndex'])->name('products.index');
    Route::post('/products', [AdminController::class, 'productStore'])->name('products.store');
    Route::put('/products/{product}', [AdminController::class, 'productUpdate'])->name('products.update');
    Route::delete('/products/{product}', [AdminController::class, 'productDestroy'])->name('products.destroy');

    // QR Codes
    Route::get('/qr-codes', [AdminController::class, 'qrIndex'])->name('qr.index');
    Route::post('/qr-codes', [AdminController::class, 'qrStore'])->name('qr.store');
    Route::put('/qr-codes/{qr}', [AdminController::class, 'qrUpdate'])->name('qr.update');
    Route::delete('/qr-codes/{qr}', [AdminController::class, 'qrDestroy'])->name('qr.destroy');

    // Playlists
    Route::get('/playlists', [AdminController::class, 'playlistIndex'])->name('playlists.index');
    Route::post('/playlists', [AdminController::class, 'playlistStore'])->name('playlists.store');
    Route::put('/playlists/{playlist}', [AdminController::class, 'playlistUpdate'])->name('playlists.update');
    Route::delete('/playlists/{playlist}', [AdminController::class, 'playlistDestroy'])->name('playlists.destroy');

    // Device TV Manager
    Route::get('/devices', [AdminController::class, 'deviceIndex'])->name('devices.index');
    Route::post('/devices', [AdminController::class, 'deviceStore'])->name('devices.store');
    Route::put('/devices/{device}', [AdminController::class, 'deviceUpdate'])->name('devices.update');
    Route::delete('/devices/{device}', [AdminController::class, 'deviceDestroy'])->name('devices.destroy');

    // Running Text
    Route::get('/running-text', [AdminController::class, 'runningTextIndex'])->name('running_text.index');
    Route::post('/running-text', [AdminController::class, 'runningTextStore'])->name('running_text.store');
    Route::put('/running-text/{running_text}', [AdminController::class, 'runningTextUpdate'])->name('running_text.update');
    Route::delete('/running-text/{running_text}', [AdminController::class, 'runningTextDestroy'])->name('running_text.destroy');

    // Layout Manager
    Route::get('/layouts', [AdminController::class, 'layoutIndex'])->name('layouts.index');
    Route::post('/layouts', [AdminController::class, 'layoutStore'])->name('layouts.store');
    Route::put('/layouts/{layout}', [AdminController::class, 'layoutUpdate'])->name('layouts.update');
    Route::delete('/layouts/{layout}', [AdminController::class, 'layoutDestroy'])->name('layouts.destroy');
});
