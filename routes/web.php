<?php

use App\Http\Controllers\PegawaiController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PegawaiController::class, 'index']);
Route::get('/tambah', [PegawaiController::class, 'createView']);
Route::post('/pegawai', [PegawaiController::class, 'create']);
