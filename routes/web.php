<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StrukController;
use Illuminate\Support\Facades\Route;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('admin')->group(function () {
    Route::get('/', [StrukController::class, 'index'])->name('home');
    Route::get('/upload', [StrukController::class, 'showUpload'])->name('upload');
    Route::post('/upload-detect', [StrukController::class, 'uploadAndDetect'])->name('upload.detect');
    Route::post('/save-detected', [StrukController::class, 'saveDetected'])->name('save.detected');
    Route::get('/riwayat', [StrukController::class, 'riwayat'])->name('riwayat');
    Route::delete('/hapus/{id}', [StrukController::class, 'hapus'])->name('hapus');
});