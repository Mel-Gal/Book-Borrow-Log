<?php

use App\Http\Controllers\BorrowLogController;
use Illuminate\Support\Facades\Route;

// Redirect root URL to the log index
Route::redirect('/', '/borrow-logs');

// Core CRUD Routes
Route::resource('borrow-logs', BorrowLogController::class)->except(['show']);