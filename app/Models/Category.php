<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    protected $table = 'categories';
    protected $fillable = ['name', 'image'];

    public function products()
    {
        return $this->hasMany(Product::class,'categories_id', 'id');
    }
    public function brands()
    {
        return $this->belongsToMany(Brand::class, 'category_brand','categories_id','brands_id');
    }
}
