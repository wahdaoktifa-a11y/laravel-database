<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaRawController;
use App\Http\Controllers\MahasiswaQBController;

Route::get('/', function () {
    return view('home');
});

Route::resource('raw', MahasiswaRawController::class);

Route::resource('qb', MahasiswaQBController::class);