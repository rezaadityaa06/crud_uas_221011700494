<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

// halaman publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/gambar/{id}', [HomeController::class, 'gambar'])->name('gambar');
Route::get('/detail/{id}', [HomeController::class, 'detail'])->name('detail');
// login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// halaman admin, harus login
Route::middleware('auth')->group(function () {
    Route::get('/campaigns/pdf', [CampaignController::class, 'exportPdf'])->name('campaigns.pdf');
    Route::resource('campaigns', CampaignController::class)->except('show');
});

// untuk hosting tanpa terminal (wasmer): buka /setup/{SETUP_TOKEN} sekali
Route::get('/setup/{token}', function ($token) {
    if (!env('SETUP_TOKEN') || $token != env('SETUP_TOKEN')) {
        abort(404);
    }
    Artisan::call('migrate', ['--force' => true, '--seed' => true]);
    return '<pre>' . Artisan::output() . '</pre>';
});
