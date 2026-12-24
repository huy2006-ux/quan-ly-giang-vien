<?php
 
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;
 
// Trang tổng quan, giới thiệu và danh sách giảng viên mẫu do controller xử lý
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/gioi-thieu', [PageController::class, 'about'])->name('about');
Route::get('/danh-sach-giang-vien', [PageController::class, 'danhSachGiangVien'])->name('giangvien.mau');