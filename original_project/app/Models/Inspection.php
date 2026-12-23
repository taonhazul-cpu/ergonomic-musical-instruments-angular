<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inspection extends Model
{
    protected $fillable = [
        'id',
        'ma_kiem_dinh',
        'id_don_hang',
        'id_san_pham',
        'ky_thuat_vien',
        'ngay_kiem_dinh',
        'ket_qua_kiem_dinh',
        'action_phim_1',
        'action_phim_12',
        'relief',
        'trang_thai',
        'ghi_chu',
    ];

    protected $casts = [
        'ket_qua_kiem_dinh' => 'array',
        'ngay_kiem_dinh' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'id_san_pham');
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'id_don_hang');
    }
}
