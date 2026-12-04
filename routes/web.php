<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\WriterController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CommentModerationController;

Route::get('/', [HomeController::class, 'index'])
        ->name('home');
Route::get('/berita/{slug}', [ArticleController::class, 'show'])
    ->name('articles.show');
    
// Halaman yang hanya bisa diakses sebelum login
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:5,1')
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Halaman yang mengharuskan pengguna sudah login
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::post('/berita/{article}/komentar', [CommentController::class, 'store'])
        ->name('comments.store');
});

// Hanya admin

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/', [AdminController::class, 'index'])
            ->name('dashboard');

        Route::get('/moderasi', [AdminController::class, 'moderation'])
            ->name('moderation');

        Route::get('/komentar', [
            CommentModerationController::class,
            'index'
        ])->name('comments.index');

        Route::patch('/komentar/{comment}/setujui', [
            CommentModerationController::class,
            'approve'
        ])->name('comments.approve');

        Route::patch('/komentar/{comment}/tolak', [
            CommentModerationController::class,
            'reject'
        ])->name('comments.reject');

        Route::patch('/artikel/{article}/terbitkan', [
            AdminController::class,
            'publish'
        ])->name('articles.publish');

        Route::patch('/artikel/{article}/tolak', [
            AdminController::class,
            'reject'
        ])->name('articles.reject');

        
    });

Route::prefix('writer')
    ->name('writer.')
    ->middleware(['auth', 'role:writer'])
    ->group(function () {
        Route::get('/', [WriterController::class, 'index'])
            ->name('dashboard');

        Route::get('/articles/create', [WriterController::class, 'create'])
            ->name('articles.create');

        Route::post('/articles', [WriterController::class, 'store'])
            ->name('articles.store');

        Route::post('/articles/{article}/submit', [WriterController::class, 'submit'])
            ->name('articles.submit');

        Route::get('/articles/{article}/edit', [WriterController::class, 'edit'])
            ->name('articles.edit');

        Route::put('/articles/{article}', [WriterController::class, 'update'])
            ->name('articles.update');

        Route::delete('/articles/{article}', [WriterController::class, 'destroy'])
            ->name('articles.destroy');
    });

// Hanya reader
Route::prefix('reader')
    ->name('reader.')
    ->middleware(['auth', 'role:reader'])
    ->group(function () {
        Route::view('/', 'dashboards.reader')
            ->name('dashboard');
    });
    