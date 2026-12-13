<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\WorkController as AdminWorkController;
use App\Http\Controllers\WorkController as PublicWorkController;
use Illuminate\Support\Facades\Route;

// 公開側（認証不要）
Route::get('/', [PublicWorkController::class, 'index'])->name('home');
Route::get('/works', [PublicWorkController::class, 'index'])->name('works.index');

// 4ジャンル一覧は /works/{work} より上に配置する
Route::prefix('works')->name('works.')->group(function () {
    Route::get('/banners', [PublicWorkController::class, 'banners'])->name('banners');
    Route::get('/illustrations', [PublicWorkController::class, 'illustrations'])->name('illustrations');
    Route::get('/web-apps', [PublicWorkController::class, 'webApps'])->name('web-apps');
    Route::get('/others', [PublicWorkController::class, 'others'])->name('others');
});

// 仮のプレビュー用ルート（本番では削除予定）〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜
Route::get('/works/preview-show', function () {
    return view('works.show');
});

Route::get('/works/{work}', [PublicWorkController::class, 'show'])->name('works.show');

// 仮のログイン画面プレビュー用（コントローラ準備前や画面確認用）〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜
Route::get('/admin/preview-login', function () {
    return view('admin.login');
});

// 仮のログイン画面プレビュー用（コントローラ準備前や画面確認用）〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜
Route::get('/admin/preview-works', function () {
    return view('admin.works.index');
});

// 仮のプレビュー用ルート（本番では削除予定）〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜
Route::get('/admin/preview-create', function () {
    return view('admin.works.create');
});

// 仮のプレビュー用ルート（本番では削除予定）〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜
Route::get('/admin/preview-edit', function () {
    return view('admin.works.edit');
});

// 仮のプレビュー用ルート（本番では削除予定）〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜〜
Route::get('/admin/preview-edit', function () {
    return view('admin.works.edit'); // 実際のBlade配置パスに合わせて調整
});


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
        Route::match(['put', 'patch'], '/works/{work}', [AdminWorkController::class, 'update'])->name('works.update');
        Route::delete('/works/{work}', [AdminWorkController::class, 'destroy'])->name('works.destroy');
    });
});