<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\TTSController;

Route::get('/', [TTSController::class, 'index']);
Route::post('/convert', [TTSController::class, 'convert'])->name('convert.text');
