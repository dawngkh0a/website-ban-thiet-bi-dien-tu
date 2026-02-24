<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Brand;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;


class ProductController extends Controller
{
    public function getList()
    {
        $products = Product::with(['brand', 'category', 'images'])->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function getCreate()
    {
        $brands = Brand::all();
        $categories = Category::All();

        return view('admin.products.create', compact('brands', 'categories' ));
    }

    public function postCreate(Request $request)
    {

        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:products'],
            'price' => ['required', 'numeric', 'min:0'],
            'brands_id' => ['nullable', 'exists:brands,id'],
            'categories_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'stock' => 'required|integer|min:0',
            'images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'], //  Hỗ trợ nhiều ảnh

        ]);

         // Kiểm tra và thêm vào bảng category_brand chỉ khi cả brands_id và categories_id không null
    if ($request->brands_id && $request->categories_id) {
        $exists = DB::table('category_brand')
            ->where('categories_id', $request->categories_id)
            ->where('brands_id', $request->brands_id)
            ->exists();

        if (!$exists) {
            DB::table('category_brand')->insert([
                'categories_id' => $request->categories_id,
                'brands_id' => $request->brands_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

        $product = new Product();
        $product->name = $request->name;
        $product->slug = Str::slug($request->name, '-');
        $product->price = $request->price;
        $product->brands_id = $request->brands_id;
        $product->categories_id = $request->categories_id;
        $product->description = $request->description;
        $product->stock = $request->stock;
        $product->save();

        // Xử lý upload nhiều ảnh và lưu vào `storage/app/product_images/`
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $filename = Str::uuid() . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('product_images', $filename); // Lưu vào storage/app/product_images/

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                ]);
            }
        }        

        return redirect()->route('admin.products');
    }
    public function getEdit($id)
    {
        $product = Product::findOrFail($id);
        $brands = Brand::all();
        $categories = Category::all();

      
        return view('admin.products.edit', compact('product', 'brands', 'categories'));
    }

    public function postEdit(Request $request, $id)
    {
        $page = $request->input('page', 1); // nếu không có thì mặc định là trang 1

        $product = Product::findOrFail($id);
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:products,name,' . $id],
            'price' => ['required', 'numeric', 'min:0'],
            'brands_id' => ['nullable', 'exists:brands,id'],
            'categories_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string'],
            'stock' => 'required|integer|min:0',
            'images.*' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'], // Hỗ trợ nhiều ảnh
        ]);

        if ($request->categories_id && $request->brands_id) {
            $exists = DB::table('category_brand')
                ->where('categories_id', $request->categories_id)
                ->where('brands_id', $request->brands_id)
                ->exists();
        
            if (!$exists) {
                DB::table('category_brand')->insert([
                    'categories_id' => $request->categories_id,
                    'brands_id' => $request->brands_id,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
        

        $product->name = $request->name;
        $product->slug = Str::slug($request->name, '-');
        $product->price = $request->price;
        $product->brands_id = $request->brands_id;
        $product->categories_id = $request->categories_id;
        $product->description = $request->description;
        $product->stock = $request->stock;
        $product->save();

       
        // Cập nhật ảnh mới nếu có
        if ($request->hasFile('images')) {
            
             // Xoá toàn bộ ảnh cũ
        $oldImages = ProductImage::where('product_id', $product->id)->get();
        foreach ($oldImages as $oldImage) {
            if (Storage::exists($oldImage->image_path)) {
                Storage::delete($oldImage->image_path);
            }
            $oldImage->delete();
        }
            
        foreach ($request->file('images') as $image) {
            $filename = Str::uuid() . '.' . $image->getClientOriginalExtension();
            $path = $image->storeAs('product_images', $filename);

            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path,
            ]);
            }

        }
        return redirect()->route('admin.products', ['page' => $page]);
        
}

    public function getDelete($id)
    {
        $page = $request->input('page', 1); // nếu không có thì mặc định là trang 1

        $product = Product::findOrFail($id);
        $images = ProductImage::where('product_id', $product->id)->get();
        foreach ($images as $image) {
            Storage::delete($image->image_path);
            $image->delete();
        }
        $product->delete();
        return redirect()->route('admin.products', ['page' => $page]);
    }
}