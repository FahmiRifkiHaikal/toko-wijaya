<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\{
    DashboardController,
    ProductController,
    TransactionController,
    ProjectController
};

Route::get('/', [DashboardController::class, 'index']);

Route::resource('products', ProductController::class);
Route::resource('transactions', TransactionController::class)
    ->only(['index', 'create', 'store']);

Route::prefix('project')->group(function () {
    Route::get('/overview', [ProjectController::class, 'overview']);
    Route::get('/timeline', [ProjectController::class, 'timeline']);
    Route::get('/risk', [ProjectController::class, 'risk']);
    Route::get('/communication', [ProjectController::class, 'communication']);
});
