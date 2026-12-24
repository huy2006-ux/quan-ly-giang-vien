<?php

namespace Database\Seeders;

use App\Models\VaiTro;
use Illuminate\Database\Seeder;

class VaiTroSeeder extends Seeder
{
    /**
     * Tạo 4 vai trò của hệ thống
     */
    public function run(): void
    {
        $vaiTros = [
            'admin' => 'Quản trị viên',
            'truong_khoa' => 'Trưởng khoa',
            'to_truong' => 'Tổ trưởng chuyên môn',
            'giang_vien' => 'Giảng viên',
        ];

        foreach ($vaiTros as $ma => $ten) {
            VaiTro::create(['ma_vai_tro' => $ma, 'ten_vai_tro' => $ten]);
        }
    }
}