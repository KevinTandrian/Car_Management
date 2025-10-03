<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
    

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Tambahkan kode ini
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/dashboard-stats', [DashboardController::class, 'getDashboardStats']);
});