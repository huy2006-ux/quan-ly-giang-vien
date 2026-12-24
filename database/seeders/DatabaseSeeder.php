<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Nạp dữ liệu mẫu cho toàn bộ ứng dụng
     */
    public function run(): void
    {
        $this->call([
            DonViSeeder::class,
            BangCapSeeder::class,
            VaiTroSeeder::class,
            GiangVienSeeder::class,
        ]);
    }
}