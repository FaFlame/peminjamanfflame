<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\LoanController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('loans.index'));

Route::resource('users', UserController::class);
Route::resource('equipments', EquipmentController::class);
Route::resource('loans', LoanController::class);
Route::patch('loans/{loan}/kembalikan', [LoanController::class, 'kembalikan'])
    ->name('loans.kembalikan');
