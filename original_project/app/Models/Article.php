<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'id',
        'tieu_de',
        'slug',
        'mo_ta_ngan',
        'noi_dung',
        'hinh',
        'id_danh_muc',
        'trang_thai',
        'is_featured',
    ];

    public function category()
    {
        return $this->belongsTo(ArticleCategory::class, 'id_danh_muc');
    }
}
