<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class CartController extends Controller
{


    public function getCart()
    {
        if (auth()->check()) {
            // Nếu người dùng đã đăng nhập, lấy giỏ hàng từ cơ sở dữ liệu
            $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();
            $cart = [];

            foreach ($cartItems as $item) {
                $cart[$item->product_id] = [
                    'name' => $item->product->name,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                    'image' => optional($item->product->images->first())->image_path ?? 'default.jpg',
                    'slug' => $item->product->slug,
                ];
            }
        } else {
            // Nếu chưa đăng nhập, lấy giỏ hàng từ session
            $cart = session()->get('cart', []);
        }

        $totalQuantity = array_sum(array_column($cart, 'quantity'));

        return view('frontend.cart', compact('cart', 'totalQuantity'));
    }

    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $quantity = $request->input('quantity', 1); // Số lượng mặc định là 1 nếu không có giá trị

        if (auth()->check()) {
            // Lưu vào cơ sở dữ liệu nếu người dùng đã đăng nhập
            $cartItem = Cart::where('user_id', auth()->id())->where('product_id', $product->id)->first();

            if ($cartItem) {
                $cartItem->increment('quantity', $quantity);
            } else {
                Cart::create([
                    'user_id' => auth()->id(),
                    'product_id' => $product->id,
                    'quantity' => $quantity
                ]);
            }
        } else {
            // Lưu vào session nếu người dùng chưa đăng nhập
            $cart = session()->get('cart', []);

            if (isset($cart[$product->id])) {
                $cart[$product->id]['quantity'] += $quantity;
            } else {
                $cart[$product->id] = [
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $quantity,
                    'image' => optional($product->images->first())->image_path ?? 'default.jpg',
                    'slug' => $product->slug,
                ];
            }

            session()->put('cart', $cart);
        }

        return redirect()->route('frontend.cart')->with('success', 'Sản phẩm đã được thêm vào giỏ hàng!');
    }

    public function removeFromCart($productId)
{
    if (auth()->check()) {
        // Nếu đã đăng nhập, xóa sản phẩm khỏi giỏ hàng database
        Cart::where('user_id', auth()->id())->where('product_id', $productId)->delete();
    } else {
        // Nếu chưa đăng nhập, xóa sản phẩm khỏi session
        $cart = session()->get('cart', []);
        unset($cart[$productId]);
        session()->put('cart', $cart);
    }

    return redirect()->route('frontend.cart')->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng!');
}

public function updateCart(Request $request)
{
    $productId = $request->id;
    $newQuantity = $request->quantity;

    if (!is_numeric($newQuantity) || $newQuantity <= 0) {
        return redirect()->back()->with('error', 'Số lượng không hợp lệ.');
    }

    $product = Product::find($productId);
    if (!$product || $newQuantity > $product->stock) {
        return redirect()->back()->with('error', 'Số lượng vượt quá hàng tồn kho.');
    }

    if (auth()->check()) {
        // Nếu đã đăng nhập, cập nhật trong database
        Cart::where('user_id', auth()->id())->where('product_id', $productId)->update([
            'quantity' => $newQuantity
        ]);
    } else {
        // Nếu chưa đăng nhập, cập nhật trong session
        $cart = session()->get('cart', []);
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $newQuantity;
            session()->put('cart', $cart);
        }
    }

    return redirect()->route('frontend.cart')->with('success', 'Cập nhật giỏ hàng thành công!');
}

}