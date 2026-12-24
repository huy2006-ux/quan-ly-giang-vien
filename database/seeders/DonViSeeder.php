<?php

namespace Database\Seeders;

use App\Models\DonVi;
use Illuminate\Database\Seeder;

class DonViSeeder extends Seeder
{
    /**
     * Tạo khoa CNTT và 3 tổ chuyên môn trực thuộc
     */
    public function run(): void
    {
        $khoa = DonVi::create(['ten_don_vi' => 'Khoa Công nghệ thông tin']);

        $toChuyenMon = ['Tổ Kỹ thuật phần mềm', 'Tổ Kỹ thuật phần cứng máy tính', 'Tổ Kỹ thuật đồ họa máy tính'];

        foreach ($toChuyenMon as $tenTo) {
            DonVi::create(['ten_don_vi' => $tenTo, 'parent_id' => $khoa->id]);
        }
    }
}