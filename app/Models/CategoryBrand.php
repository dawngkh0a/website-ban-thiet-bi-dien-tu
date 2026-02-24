<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryBrand extends Model
{
    use HasFactory;

    protected $table = 'category_brand'; // Tên bảng trung gian

    protected $fillable = ['categories_id', 'brands_id'];
    public function category()
    {
        return $this->belongsTo(Category::class, 'categories_id', 'id');
    }
    public function brands()
    {
        return $this->belongsTo(Brand::class, 'brands_id', 'id');
    }
}
