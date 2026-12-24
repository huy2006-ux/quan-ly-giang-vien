<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tạo bảng bangcap (Cao đẳng, Đại học, Thạc sĩ, Tiến sĩ)
     */
    public function up(): void
    {
        Schema::create('bangcap', function (Blueprint $table) {
            $table->id();
            $table->string('ten_bang_cap', 50)->unique();
            $table->timestamps();
        });
    }

    /**
     * Xóa bảng bangcap khi rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('bangcap');
    }
};