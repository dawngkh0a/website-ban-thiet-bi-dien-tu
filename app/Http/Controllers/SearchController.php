<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    // Gợi ý tìm kiếm
    public function suggestions(Request $request)
    {
        $query = $request->get('query');
        $products = Product::with(['category', 'images'])
            ->where('name', 'like', "%$query%")
            ->get();

        $results = $products->map(function($product) {
            $image = $product->images->first() ? asset('/storage/app/' . $product->images->first()->image_path) : asset('images/default.jpg');            
            return [
                'name' => $product->name,
                'slug' => $product->slug,
                'category' => $product->category ? $product->category->slug : null, // Kiểm tra category tồn tại
                'image' => $image,
            ];
        });

        return response()->json($results);
    }
    // Trang kết quả tìm kiếm
    public function search(Request $request)
    {
        $query = $request->get('query');
        $products = Product::with(['category', 'images'])
            ->where('name', 'like', "%{$query}%")
            ->orWhereHas('category', function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->orWhereHas('brand', function ($q) use ($query) {
                $q->where('name', 'like', "%{$query}%");
            })
            ->paginate(12);

        return view('frontend.search', compact('products', 'query'));
    }
}