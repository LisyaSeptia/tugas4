<?php

use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/validasi-acara');
});

Route::get('/validasi-acara', [EventController::class, 'index']);
Route::post('/validasi-acara', [EventController::class, 'simpan']);
