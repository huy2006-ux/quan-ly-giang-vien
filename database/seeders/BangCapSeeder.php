<?php

namespace Database\Seeders;

use App\Models\BangCap;
use Illuminate\Database\Seeder;

class BangCapSeeder extends Seeder
{
    /**
     * Tạo 4 loại bằng cấp
     */
    public function run(): void
    {
        foreach (['Cao đẳng', 'Đại học', 'Thạc sĩ', 'Tiến sĩ'] as $ten) {
            BangCap::create(['ten_bang_cap' => $ten]);
        }
    }
}
