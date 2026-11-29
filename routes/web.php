<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConferenceController;
use Illuminate\Support\Facades\Route;

// Main page - list of conferences
Route::get('/', [ConferenceController::class, 'index'])->name('conferences.index');

// Authentication (login only for guests, logout only for logged in users)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Conference management - only for logged in users
Route::middleware('auth')->group(function () {
    Route::resource('conferences', ConferenceController::class)->only([
        'create',
        'store',
        'edit',
        'update',
        'destroy',
    ]);
});

// Single conference view - available for everyone
Route::resource('conferences', ConferenceController::class)->only(['show']);