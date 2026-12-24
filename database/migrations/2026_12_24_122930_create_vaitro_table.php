<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tạo bảng vaitro (vai trò của tài khoản)
     */
    public function up(): void
    {
        Schema::create('vaitro', function (Blueprint $table) {
            $table->id();
            // Mã dùng trong code để phân quyền: admin, truong_khoa, to_truong, giang_vien
            $table->string('ma_vai_tro', 30)->unique();
            // Tên hiển thị: Quản trị viên, Trưởng khoa, Tổ trưởng chuyên môn, Giảng viên
            $table->string('ten_vai_tro', 100);
            $table->timestamps();
        });
    }

    /**
     * Xóa bảng vaitro khi rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('vaitro');
    }
};