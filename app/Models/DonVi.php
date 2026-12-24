<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DonVi extends Model
{
    // Tên bảng không theo quy ước số nhiều nên phải khai báo
    protected $table = 'donvi';

    // Các cột được phép gán hàng loạt bằng create(), update()
    protected $fillable = ['ten_don_vi', 'parent_id'];

    // Đơn vị cha (tổ thuộc khoa)
    public function parent(): BelongsTo
    {
        return $this->belongsTo(DonVi::class, 'parent_id');
    }

    // Các đơn vị con (khoa có nhiều tổ)
    public function children(): HasMany
    {
        return $this->hasMany(DonVi::class, 'parent_id');
    }

    // Một đơn vị có nhiều giảng viên
    public function giangViens(): HasMany
    {
        return $this->hasMany(GiangVien::class, 'donvi_id');
    }

    // Tên đầy đủ: "Tổ ... - Khoa ..." nếu có đơn vị cha
    public function tenDayDu(): string
    {
        return $this->parent ? $this->ten_don_vi . ' - ' . $this->parent->ten_don_vi : $this->ten_don_vi;
    }
}