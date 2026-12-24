<?php

namespace Database\Factories;

use App\Models\BangCap;
use App\Models\DonVi;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\GiangVien>
 */
class GiangVienFactory extends Factory
{
    /**
     * Định nghĩa dữ liệu mẫu cho một giảng viên
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $hoTen = fake()->lastName() . ' ' . fake()->middleName() . ' ' . fake()->firstName();

        return [
            'ma_gv' => fake()->unique()->numerify('GV###'),
            'ho_ten' => $hoTen,
            // Ví dụ: Nguyễn Văn An -> nguyen.van.an25@hactech.edu.vn
            'email' => Str::slug($hoTen, '.') . fake()->unique()->numberBetween(10, 99) . '@hactech.edu.vn',
            'so_dien_thoai' => '09' . fake()->numerify('########'),
            // Chỉ chọn các tổ chuyên môn (đơn vị có đơn vị cha)
            'donvi_id' => DonVi::whereNotNull('parent_id')->inRandomOrder()->value('id'),
            'bangcap_id' => BangCap::inRandomOrder()->value('id'),
        ];
    }
}