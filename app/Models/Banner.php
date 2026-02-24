<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Banner extends Model
{
    use HasFactory;

    // Khai báo tên bảng
    protected $table = 'banners';

    // Khai báo các cột có thể gán giá trị
    protected $fillable = ['name', 'name_slug', 'url', 'thumb', 'sort_by', 'active'];
}
