<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Review;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, $category, $productSlug)
{
    $product = Product::where('slug', $productSlug)->firstOrFail();
    
    // Validate và lưu đánh giá như bạn đang làm
    $request->validate([
        'rating' => ['required', 'integer', 'min:1', 'max:5'],
        'comment' => ['nullable', 'string', 'max:1000'],
    ]);

    Review::updateOrCreate(
        [
            'user_id' => Auth::id(),
            'product_id' => $product->id
        ],
        [
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]
    );

    return redirect()->back()->with('success', 'Đánh giá của bạn đã được ghi nhận!');
}

}