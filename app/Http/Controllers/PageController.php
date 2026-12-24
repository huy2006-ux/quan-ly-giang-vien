<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    // Hiển thị trang giới thiệu: truyền dữ liệu bằng mảng
    public function about()
    {
        return view('about', [
            'monHoc' => 'MH31 - Xây dựng website bằng phần mềm mã nguồn mở',
            'donVi' => 'Khoa Công nghệ thông tin - Trường Cao đẳng nghề Bách khoa Hà Nội',
            'congNghe' => ['PHP 8.2', 'Laravel 12', 'MySQL', 'Bootstrap 5', 'Git/GitHub'],
        ]);
    }
}