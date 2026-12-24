<?php

namespace App\Http\Controllers;

use App\Models\GiangVien;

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

    // Hiển thị danh sách giảng viên lấy từ cơ sở dữ liệu
    public function danhSachGiangVien()
    {
        $giangViens = GiangVien::with(['donVi.parent', 'bangCap'])
            ->orderBy('ma_gv')
            ->get();

        return view('pages.giang-vien', compact('giangViens'));
    }

    public function thongTinGiangVien(string $ma)
    {
        $giangVien = GiangVien::where('ma_gv', $ma)->firstOrFail();

        return view('pages.thong-tin', [
            'tieuDe' => 'Thông tin giảng viên',
            'noiDung' => "Thông tin giảng viên có mã: {$giangVien->ma_gv}",
        ]);
    }

    public function xinChao(?string $ten = null)
    {
        abort_if($ten !== null && preg_match('/\A\p{L}+\z/u', $ten) !== 1, 404);

        return view('pages.thong-tin', [
            'tieuDe' => 'Xin chào',
            'noiDung' => 'Xin chào '.($ten ?? 'thầy cô').'!',
        ]);
    }

    public function lienKet()
    {
        return view('pages.thong-tin', [
            'tieuDe' => 'Liên kết',
            'noiDung' => 'Một số trang hữu ích',
            'lienKet' => [
                'Giảng viên GV001' => route('giangvien.detail', ['ma' => 'GV001']),
                'Xin chào Hoa' => route('xin-chao', ['ten' => 'Hoa']),
            ],
        ]);
    }

    public function lienHe()
    {
        return view('pages.thong-tin', [
            'tieuDe' => 'Liên hệ',
            'noiDung' => 'Liên hệ: Khoa Công nghệ thông tin - Trường Cao đẳng nghề Bách khoa Hà Nội - Email: cntt@hactech.edu.vn',
        ]);
    }

}