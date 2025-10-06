<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;



Route::get('/', [AdminController::class, 'index']);
Route::get('/riwayat', [AdminController::class, 'show']);
Route::get('/dokumen', [AdminController::class, 'show']);
Route::get('/create', [AdminController::class, 'create']);
Route::get('/update', [AdminController::class, 'update']);
Route::get('/delete', [AdminController::class, 'destroy']);

Route::get('/auth', [AuthController::class, 'index']);
Route::post('/auth/login', [AuthController::class, 'login']);




