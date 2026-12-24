<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GiangVien extends Model
{
    use HasFactory;

    protected $table = 'giangvien';

    protected $fillable = ['ma_gv', 'ho_ten', 'email', 'so_dien_thoai', 'donvi_id', 'bangcap_id'];

    // Mỗi giảng viên thuộc một đơn vị (tổ chuyên môn hoặc khoa)
    public function donVi(): BelongsTo
    {
        return $this->belongsTo(DonVi::class, 'donvi_id');
    }

    // Mỗi giảng viên có một bằng cấp cao nhất (có thể chưa cập nhật)
    public function bangCap(): BelongsTo
    {
        return $this->belongsTo(BangCap::class, 'bangcap_id');
    }

    // Mỗi giảng viên có tối đa một tài khoản đăng nhập
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'giangvien_id');
    }

    public static function taoMaMoi(): string
    {
        $maLonNhat = static::orderByDesc('ma_gv')->value('ma_gv');
        $soTiepTheo = $maLonNhat ? (int) substr($maLonNhat, 2) + 1 : 1;

        return \sprintf('GV%03d', $soTiepTheo);
    }
}