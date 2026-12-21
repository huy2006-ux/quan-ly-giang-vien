routes/web.php
<?php
 
use Illuminate\Support\Facades\Route;
 
// Route trả về view, đặt tên là home
Route::get('/', function () {
    return view('welcome');
})->name('home');
 
// Route trả về chuỗi văn bản, đặt tên là about
Route::get('/gioi-thieu', function () {
    return 'Hệ thống quản lý giảng viên - Khoa Công nghệ thông tin - Trường Cao đẳng nghề Bách khoa Hà Nội';
})->name('about');

// Tham số bắt buộc {ma}: mã giảng viên dạng GV + 3 chữ số
Route::get('/giang-vien/{ma}', function ($ma) {
    return 'Thông tin giảng viên có mã: ' . $ma;
})->where('ma', 'GV[0-9]{3}')->name('giangvien.ma');

// Tham số tùy chọn {ten?} cần giá trị mặc định cho biến $ten
Route::get('/xin-chao/{ten?}', function ($ten = 'thầy cô') {
    return 'Xin chào ' . $ten . '! Chào mừng đến với Hệ thống quản lý giảng viên.';
})->where('ten', '[A-Za-z]+')->name('xinchao');

// Sinh đường dẫn từ tên route bằng hàm route()
Route::get('/lien-ket', function () {
    $html = '<h3>Danh sách liên kết sinh bằng hàm route()</h3>';
    $html .= '<p><a href="' . route('home') . '">Trang chủ</a>: ' . route('home') . '</p>';
    $html .= '<p><a href="' . route('about') . '">Giới thiệu</a>: ' . route('about') . '</p>';
    $html .= '<p><a href="' . route('giangvien.ma', ['ma' => 'GV001']) . '">Giảng viên GV001</a>: ' . route('giangvien.ma', ['ma' => 'GV001']) . '</p>';
    $html .= '<p><a href="' . route('xinchao', ['ten' => 'Hoa']) . '">Chào cô Hoa</a>: ' . route('xinchao', ['ten' => 'Hoa']) . '</p>';

    return $html;
})->name('links');

// Trang liên hệ: thêm ở nhánh feature/trang-lien-he (Bài tập 6)
Route::get('/lien-he', function () {
    return 'Liên hệ: Khoa Công nghệ thông tin - Trường Cao đẳng nghề Bách khoa Hà Nội - Email: cntt@hactech.edu.vn';
})->name('lienhe');