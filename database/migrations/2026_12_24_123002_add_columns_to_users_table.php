<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Thêm cột username, vaitro_id, giangvien_id vào bảng users
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 50)->unique()->after('id');
            $table->foreignId('vaitro_id')->after('password')->constrained('vaitro');
            // unique(): một giảng viên chỉ có một tài khoản; tài khoản admin để NULL
            $table->foreignId('giangvien_id')->nullable()->unique()->after('vaitro_id')
                ->constrained('giangvien')->nullOnDelete();
        });
    }

    /**
     * Xóa các cột đã thêm khi rollback (xóa khóa ngoại trước, xóa cột sau)
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['vaitro_id']);
            $table->dropForeign(['giangvien_id']);
            $table->dropColumn(['username', 'vaitro_id', 'giangvien_id']);
        });
    }
};