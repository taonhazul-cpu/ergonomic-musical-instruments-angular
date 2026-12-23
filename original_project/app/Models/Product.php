<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'id',
        'slug',
        'ten',
        'danh_muc',
        'slug_danh_muc',
        'thuong_hieu',
        'gia',
        'gia_cu',
        'giam_gia',
        'nhan',
        'danh_gia',
        'luot_danh_gia',
        'hinh_anh',
        'mo_ta',
        'thong_so_ky_thuat',
        'phan_khuc_gia',
        'diem_emi',
        'loi_ich_co_xuong_khop',
        'trieu_chung_phu_hop',
        'kich_co_tay_de_xuat',
        'thong_so_cong_thai_hoc',
        'con_hang',
    ];

    protected $casts = [
        'thong_so_ky_thuat' => 'array',
        'trieu_chung_phu_hop' => 'array',
        'thong_so_cong_thai_hoc' => 'array',
        'con_hang' => 'boolean',
        'diem_emi' => 'integer',
        'gia' => 'float',
        'gia_cu' => 'float',
        'danh_gia' => 'float',
        'luot_danh_gia' => 'integer',
    ];

    public function getEmiBadgeColorAttribute()
    {
        if ($this->diem_emi >= 95) return 'emerald';
        if ($this->diem_emi >= 90) return 'amber';
        return 'sky';
    }

    public function getTierLabelAttribute()
    {
        $tiers = [
            'entry' => 'Phổ Thông & Phụ Kiện',
            'mid' => 'Tầm Trung & Nâng Cao',
            'flagship' => 'Flagship Custom Shop',
        ];
        return $tiers[$this->phan_khuc_gia] ?? 'Đa Dụng';
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'id_san_pham');
    }

    public function inspections()
    {
        return $this->hasMany(Inspection::class, 'id_san_pham');
    }

    public function getFormattedPriceAttribute()
    {
        return number_format($this->gia, 0, ',', '.') . ' ₫';
    }

    public function getFormattedOldPriceAttribute()
    {
        return $this->gia_cu ? number_format($this->gia_cu, 0, ',', '.') . ' ₫' : null;
    }
}
