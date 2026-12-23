<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    protected $fillable = ['id', 'url', 'link', 'vi_tri', 'thu_tu_hien_thi', 'trang_thai'];
}
