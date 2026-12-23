<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArticleCategory extends Model
{
    protected $fillable = ['id', 'ten', 'slug', 'thu_tu_hien_thi', 'trang_thai'];

    public function articles()
    {
        return $this->hasMany(Article::class, 'id_danh_muc');
    }
}
