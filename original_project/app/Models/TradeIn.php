<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TradeIn extends Model
{
    protected $fillable = [
        'id',
        'id_user',
        'ho_ten',
        'dien_thoai',
        'email',
        'loai_nhac_cu',
        'thuong_hieu_cu',
        'tinh_trang',
        'nam_mua',
        'hinh_anh',
        'id_san_pham_muon_doi',
        'gia_de_xuat',
        'trang_thai',
        'ghi_chu',
    ];

    public function desiredProduct()
    {
        return $this->belongsTo(Product::class, 'id_san_pham_muon_doi');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
