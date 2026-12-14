<?php

use App\Http\Controllers\NameController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layout');
})->name('home');

Route::get('/names', [NameController::class, 'index'])->name('names.index');