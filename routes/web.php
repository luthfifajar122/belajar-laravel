<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'dashboard']);
Route::get('/about', [PageController::class, 'about']);
Route::get('/contact', [PageController::class, 'contact']);
Route::get('/form', [PageController::class, 'form']);
Route::post('/simpan', [PageController::class, 'simpan']);
Route::get ('/edit/{id}', [PageController::class, 'edit']);
Route::put('/update/{id}', [PageController::class, 'update']);
Route::delete('/delete/{id}', [PageController::class, 'delete']);
Route::get('/mahasiswa', [PageController::class, 'home']);


