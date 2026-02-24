<?php

namespace App\Models;
use App\Models\CategoryBrand;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;
    protected $table = 'products';
    protected $fillable = ['name', 'slug', 'categories_id', 'brands_id', 'description', 'price', 'stock'];

    public function category()
    {
        return $this->belongsTo(Category::class,'categories_id','id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class,'brands_id','id');
    }
    public function categoryBrands()
{
    return $this->hasMany(CategoryBrand::class, 'brands_id', 'brands_id');
}

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function averageRating()
{
    return $this->reviews()->avg('rating');
}


    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class,'product_id','id');
    }
    
    public function images()
    {
        return $this->hasMany(ProductImage::class,'product_id','id');
    }


}