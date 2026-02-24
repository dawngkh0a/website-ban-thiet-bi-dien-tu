<?php

namespace App\Http\Controllers;
use App\Models\CategoryBrand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Banner;
use App\Models\Brand;
use App\Models\ProductImage;
use App\Models\Review; 
use Illuminate\Support\Str;


use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function getCategoriesAndBrands()
    {
        $categories = Category::with('brands')->get();
        $brandsByCategory = [];

        foreach ($categories as $category) {
            $brandsByCategory[$category->slug] = $category->brands;
        }

        return compact('categories', 'brandsByCategory');
    }

   public function getHome()
{
    $products = Product::latest()->take(8)->get();
    $banners = Banner::where('active', 1)->orderBy('sort_by', 'asc')->get();
    $brands = Brand::all();
    $data = $this->getCategoriesAndBrands();

    // Lấy danh mục theo slug
    $phoneCategory = Category::where('slug', 'dien-thoai')->first();
    $laptopCategory = Category::where('slug', 'laptop')->first();

    // Lọc sản phẩm theo từng danh mục (nếu tồn tại)
    $phones = $phoneCategory 
        ? Product::where('categories_id', $phoneCategory->id)->take(8)->get()
        : collect();

    $laptops = $laptopCategory 
        ? Product::where('categories_id', $laptopCategory->id)->take(8)->get()
        : collect();

    return view('frontend.home', array_merge($data, compact(
        'banners',
        'products',
        'brands',
        'phones',
        'laptops'
    )));
}




public function getProductsByBrand($category_slug, $brand_slug)
{
    $category = Category::where('slug', $category_slug)->firstOrFail();
    $brand = Brand::where('slug', $brand_slug)->firstOrFail();

    $exists = CategoryBrand::where('categories_id', $category->id)
                            ->where('brands_id', $brand->id)
                            ->exists();

    if (!$exists) {
        abort(404, 'Thương hiệu này không thuộc danh mục được chọn');
    }
    $sort = request('sort');

    $query = Product::where('categories_id', $category->id)
    ->where('brands_id', $brand->id);

switch ($sort) {
case 'latest':
$query->orderBy('created_at', 'desc');
break;
case 'price_asc':
$query->orderBy('price', 'asc');
break;
case 'price_desc':
$query->orderBy('price', 'desc');
break;
default:
$query->latest(); // mặc định
}

$products = $query->paginate(15);

    $brands = $category->brands;
    $currentCategory = $category->name;
    $data = $this->getCategoriesAndBrands();

    return view('frontend.products', array_merge($data, compact('products', 'category', 'brand', 'currentCategory', 'brands')));
}

    
    
    public function getProducts($category_slug = null)
    {
        $data = $this->getCategoriesAndBrands();
        $currentCategory = 'Tất cả sản phẩm';
        $brands = Brand::all();
        $category = null;
        $products = Product::latest()->paginate(15);
        $sort = request('sort');
$query = Product::query();

    
if ($category_slug) {
    $category = Category::where('slug', $category_slug)->firstOrFail();
    $currentCategory = $category->name;
    $brands = $category->brands;
    $query->where('categories_id', $category->id);
} else {
    $category = null;
}

switch ($sort) {
    case 'latest':
        $query->orderBy('created_at', 'desc');
        break;
    case 'price_asc':
        $query->orderBy('price', 'asc');
        break;
    case 'price_desc':
        $query->orderBy('price', 'desc');
        break;
    default:
        $query->latest(); // mặc định
}

$products = $query->paginate(15);
        return view('frontend.products', array_merge($data, compact('products', 'currentCategory', 'category', 'brands')));
    }
    

    

public function getProductDetail($category_slug, $product_slug)
{
    
    // Kiểm tra sản phẩm có tồn tại không
    $product = Product::with('category')->where('slug', $product_slug)->firstOrFail();
    $category = Category::where('slug', $category_slug)->firstOrFail();

     // Lấy danh sách đánh giá kèm tên người dùng
     $reviews = Review::where('product_id', $product->id)
     ->with('user') // nếu có quan hệ user() trong model Review
     ->latest()
     ->get();

     // Tính trung bình số sao (nếu có)
     $averageRating = $product->reviews()->avg('rating');
    // Kiểm tra danh mục có đúng không
    if ($product->category->slug !== $category_slug) {
        abort(404);
    }

    // Lấy sản phẩm liên quan
    $relatedProducts = Product::with(['images', 'category'])
    ->where('categories_id', $product->categories_id)
    ->where('id', '!=', $product->id)
    ->take(4)
    ->get();

                                if ($relatedProducts->isEmpty()) {
                                    $relatedProducts = null;
                                }
    $data = $this->getCategoriesAndBrands();

    return view('frontend.product_detail', array_merge($data, compact('product','category', 'relatedProducts', 'reviews', 'averageRating')));
}


    public function getRegister()
    {
        return view('user.register', $this->getCategoriesAndBrands());
    }

    public function getLogin()
    {
        return view('user.login', $this->getCategoriesAndBrands());
    }
}