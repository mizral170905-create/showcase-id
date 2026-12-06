<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardWorkController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ProfileShowController;
use App\Http\Controllers\WorkController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WorkController::class, 'index'])->name('home');
Route::get('/works/{work:slug}', [WorkController::class, 'show'])->name('works.show');
Route::get('/creators/{user}', [ProfileShowController::class, 'show'])->name('creators.show');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', [DashboardWorkController::class, 'index'])->name('dashboard');
    Route::post('dashboard/works', [DashboardWorkController::class, 'store'])->name('dashboard.works.store');
    Route::put('dashboard/works/{work}', [DashboardWorkController::class, 'update'])->name('dashboard.works.update');
    Route::delete('dashboard/works/{work}', [DashboardWorkController::class, 'destroy'])->name('dashboard.works.destroy');

    Route::post('/works/{work:slug}/comments', [CommentController::class, 'store'])->name('works.comments.store');
    Route::delete('/works/{work:slug}/comments/{comment}', [CommentController::class, 'destroy'])->name('works.comments.destroy');
    Route::post('/works/{work:slug}/like', [LikeController::class, 'toggle'])->name('works.like');
});

require __DIR__.'/settings.php';
