<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request; 
use Illuminate\Support\Facades\Session;
use App\Models\Cart;



class LoginController extends Controller
{
    
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected function redirectTo()
    {

        if (Auth::user()->role == 'admin') {
            return route('admin.home');
        }
        if (Auth::user()->role == 'customer') {
            return route('customer.home');
        }
    }
    
    public function authenticated(Request $request, $user)
    {
        
        // Lấy giỏ hàng từ session
        $sessionCart = session()->get('cart', []);
    
        if (!empty($sessionCart)) {
            // Đồng bộ giỏ hàng từ session vào cơ sở dữ liệu
            foreach ($sessionCart as $productId => $item) {
                // Tìm sản phẩm trong giỏ hàng của người dùng
                $cartItem = Cart::where('user_id', $user->id)->where('product_id', $productId)->first();
    
                if ($cartItem) {
                    // Nếu sản phẩm đã có trong giỏ, tăng số lượng
                    $cartItem->increment('quantity', $item['quantity']);
                } else {
                    // Nếu sản phẩm chưa có trong giỏ, tạo mới
                    Cart::create([
                        'user_id' => $user->id,
                        'product_id' => $productId,
                        'quantity' => $item['quantity']
                    ]);
                }
            }
    
            // Xóa giỏ hàng trong session sau khi đồng bộ
            session()->forget('cart');
        }
    
        // Cập nhật tổng số lượng giỏ hàng trong cơ sở dữ liệu
        $totalQuantity = Cart::where('user_id', $user->id)->sum('quantity');
    
        // Cập nhật vào session để hiển thị trên giao diện
        session(['totalQuantity' => $totalQuantity]);
    
        return redirect()->route('frontend.home'); // Điều hướng về trang chủ sau khi đăng nhập
    }
    
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}
