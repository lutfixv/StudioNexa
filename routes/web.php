<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', [LandingController::class, 'home'])->name('home');
Route::get('/pricing', [LandingController::class, 'pricing'])->name('pricing');
Route::middleware(['auth', 'verified'])->group(function () {
    Route::resource('projects', ProjectController::class)->only([
        'index',
        'create',
        'store',
        'show',
        'destroy',
    ]);
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'verified', 'admin'])
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::resource('projects', ProjectController::class)
            ->names('admin.projects');
    });

require __DIR__ . '/auth.php';
