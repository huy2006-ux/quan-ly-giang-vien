<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    // Hiển thị trang Tổng quan
    public function index()
    {
        $tenKhoa = 'Khoa Công nghệ thông tin';
        $thongKe = [
            'Tổng số giảng viên' => 16,
            'Tổ chuyên môn' => 3,
            'Giảng viên có bằng Thạc sĩ' => 9,
        ];
        $chucNang = [
            'Quản lý hồ sơ giảng viên theo tổ chuyên môn',
            'Tìm kiếm, lọc giảng viên theo mã, đơn vị, bằng cấp',
            'Đăng ký, đăng nhập, quên mật khẩu',
            'Phân quyền xem thông tin theo vai trò',
        ];

        return view('home', compact('tenKhoa', 'thongKe', 'chucNang'));
    }
}