<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    protected $fillable = ['id', 'id_user', 'session_id', 'id_san_pham', 'so_luong'];

    public function product()
    {
        return $this->belongsTo(Product::class, 'id_san_pham');
    }
}
