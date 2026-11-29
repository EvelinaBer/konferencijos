<?php

use App\Http\Controllers\ConferenceController;
use Illuminate\Support\Facades\Route;

// Main page - list of conferences
Route::get('/', [ConferenceController::class, 'index'])->name('conferences.index');

// Single conference view
Route::get('/conferences/{conference}', [ConferenceController::class, 'show'])->name('conferences.show');