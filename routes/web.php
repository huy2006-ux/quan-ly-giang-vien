<?php

use App\Http\Controllers\GiangVienController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/gioi-thieu', [PageController::class, 'about'])->name('about');

Route::resource('giang-vien', GiangVienController::class)
    ->parameters(['giang-vien' => 'giangvien'])
    ->names('giangvien');