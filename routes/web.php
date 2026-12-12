<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SessionController;

Route::get('/', [SessionController::class, 'index'])
    ->name('form');

Route::post('/simpan', [SessionController::class, 'simpan'])
    ->name('simpan');

Route::get('/hasil', [SessionController::class, 'hasil'])
    ->name('hasil');

Route::post('/hapus', [SessionController::class, 'hapus'])
    ->name('hapus');