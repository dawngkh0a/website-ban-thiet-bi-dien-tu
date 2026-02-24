<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Product;
use App\Models\ProductImage;

class ProductImageController extends Controller
{
    // Hiển thị danh sách ảnh của sản phẩm
    public function getList($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.product_images.index', compact('product'));
    }

    // Lưu ảnh mới vào sản phẩm
    public function postCreate(Request $request, $productId)
    {
        $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $product = Product::findOrFail($id);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $filename = time() . '-' . $image->getClientOriginalName();
                $path = Storage::putFileAs('product_images', $image, $filename);

                ProductImage::create([
                    'product_id' => $product->id,
                    'image_path' => $path,
                ]);
            }
        }

        return redirect()->route('admin.product_images', $id);
                        
    }
    // Xóa ảnh
    public function getDelete($id)
    {
        $image = ProductImage::findOrFail($id);

        // Xóa file ảnh từ storage
        if (Storage::exists($image->image_path)) {
            Storage::delete($image->image_path);
        }

        $image->delete();

        return back()->with('success', 'Ảnh đã được xóa!');
    }
}
