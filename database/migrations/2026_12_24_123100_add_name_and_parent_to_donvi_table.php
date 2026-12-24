<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donvi', function (Blueprint $table) {
            $table->string('ten_don_vi', 100);
            $table->foreignId('parent_id')->nullable()
                ->constrained('donvi')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('donvi', function (Blueprint $table) {
            $table->dropForeign(['parent_id']);
            $table->dropColumn(['ten_don_vi', 'parent_id']);
        });
    }
};
