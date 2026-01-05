<?php

use App\Http\Controllers\LatihanController;

use Illuminate\Support\Facades\Route;

Route::get('/belajar', [LatihanController::class, 'index']);

Route::get('/belajar/tambah', [LatihanController::class, 'create']);

Route::post('/belajar/simpan', [LatihanController::class, 'store']);