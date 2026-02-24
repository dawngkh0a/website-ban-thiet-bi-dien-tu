<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;
    protected $table = 'brands';
    protected $fillable = ['name', 'image'];

    public function products()
    {
        return $this->hasMany(Product::class,'brands_id', 'id');
    }
    public function category()
    {
        return $this->belongsToMany(Category::class, 'category_brand','brands_id','categories_id');
    }
}
