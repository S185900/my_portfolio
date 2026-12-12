<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\WorkController as AdminWorkController;
use App\Http\Controllers\WorkController as PublicWorkController;
use Illuminate\Support\Facades\Route;

// 公開側（認証不要）
Route::get('/', [PublicWorkController::class, 'index'])->name('home');
Route::get('/works', [PublicWorkController::class, 'index'])->name('works.index');
Route::get('/works/{work}', [PublicWorkController::class, 'show'])->name('works.show');

// 管理側（ログイン画面・認証処理は認証不要）
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    // 管理側（認証必須）
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/works/create', [AdminWorkController::class, 'create'])->name('works.create');
        Route::post('/works', [AdminWorkController::class, 'store'])->name('works.store');
        Route::get('/works/{work}/edit', [AdminWorkController::class, 'edit'])->name('works.edit');
        Route::put('/works/{work}', [AdminWorkController::class, 'update'])->name('works.update');
        Route::delete('/works/{work}', [AdminWorkController::class, 'destroy'])->name('works.destroy');
    });
});