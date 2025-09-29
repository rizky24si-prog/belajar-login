<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;


Route::get('/', [AdminController::class, 'index']);
Route::get('/riwayat', [AdminController::class, 'show']);
Route::get('/dokumen', [AdminController::class, 'show']);
Route::get('/create', [AdminController::class, 'create']);
Route::get('/update', [AdminController::class, 'update']);
Route::get('/delete', [AdminController::class, 'destroy']);


