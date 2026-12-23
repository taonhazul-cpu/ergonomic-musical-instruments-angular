<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'id',
        'id_don_hang',
        'id_san_pham',
        'gia',
        'so_luong',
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
