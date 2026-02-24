<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\Category;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Product;
use App\Models\OrderDetail;

class CustomerController extends Controller
{
    public function getHome()
    {
        $categories = Category::all();
        if (Auth::check()) {
            $user = User::find(Auth::user()->id);
            return view('user.home', compact('user', 'categories'));
        } else
            return redirect()->route('user.login', compact('categories'));
    }
    public function getCheckout()
    {
        $categories = Category::all();

        if (Auth::check()) {
            // Lấy giỏ hàng của người dùng từ cơ sở dữ liệu (nếu có)
            $cartItems = Cart::where('user_id', Auth::id())->with('product')->get();
            $cart = [];
    
            // Chuyển giỏ hàng từ cơ sở dữ liệu thành mảng
            foreach ($cartItems as $item) {
                $cart[] = [
                    'id' => $item->product_id,
                    'name' => $item->product->name,
                    'price' => $item->product->price,
                    'quantity' => $item->quantity,
                ];
            }
        } else {
            // Nếu người dùng chưa đăng nhập, lấy giỏ hàng từ session
            $cart = session()->get('cart', []);
        }
    

        // Tính tổng tiền
        $total_price = 0;
        foreach ($cart as $item) {
            $total_price += $item['quantity'] * $item['price'];
        }


        return view('user.checkout', compact('cart', 'total_price', 'categories'));
    }

    public function postCheckout(Request $request)
    {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    $userId = Auth::id();

    // Xác thực dữ liệu đầu vào
    $request->validate([
        'phone' => 'required|numeric',
        'shipping_address' => 'required|string',
        'notes' => 'nullable|string',
    ]);

    // Lấy giỏ hàng từ database hoặc session
    if (auth()->check()) {
        $cartItems = Cart::where('user_id', auth()->id())->with('product')->get();
        $cart = [];

        foreach ($cartItems as $item) {
            $cart[$item->product_id] = [
                'id' => $item->product_id,
                'name' => $item->product->name,
                'price' => $item->product->price,
                'quantity' => $item->quantity,
            ];
        }
    } else {
        $cart = session()->get('cart', []);
    }

    if (empty($cart)) {
        return redirect()->back()->with('error', 'Giỏ hàng trống. Không thể đặt hàng.');
    }

    // Tính tổng tiền
    $total_price = 0;
    foreach ($cart as $item) {
        $total_price += $item['quantity'] * $item['price'];
    }
    

        $order = new Order();
    $order->users_id = $userId;
    $order->order_statuses_id = 1;  // Giả sử "1" là trạng thái "Đang chờ"
    $order->total_price = $total_price;
    $order->shipping_address = $request->input('shipping_address');
    $order->phone = $request->input('phone');
    $order->notes = $request->input('notes');
    $order->save();


    // Lưu chi tiết đơn hàng và trừ số lượng tồn kho
    foreach ($cart as $item) {
        if (isset($item['id'], $item['quantity'], $item['price'])) {
            $orderDetail = new OrderDetail();
            $orderDetail->orders_id = $order->id;
            $orderDetail->products_id = $item['id'];
            $orderDetail->quantity = $item['quantity'];
            $orderDetail->price = $item['price'];
            $orderDetail->total_price = $item['quantity'] * $item['price']; // Thành tiền
            $orderDetail->save();

            // Giảm số lượng tồn kho sau khi đặt hàng
            $product = Product::find($item['id']);
            if ($product) {
                $product->decrement('stock', $item['quantity']); // Giảm tồn kho
            }
        }
    }

    // Xóa giỏ hàng
    auth()->check() ? Cart::where('user_id', auth()->id())->delete() : session()->forget('cart');

    return redirect()->route('user.checkout_complete')->with('success', 'Đặt hàng thành công!');
}


    public function getCheckoutComplete()
    {
        return view('user.checkout_complete');
    }

    public function getOrder(Request $request, $id = '')
{
    if (!$id) {
        $id = Auth::user()->id;
    }
    $user = User::findOrFail($id);
    $status = $request->input('status'); // Lấy trạng thái đơn hàng từ query string nếu có

    // Khởi tạo query cho đơn hàng của user
    $ordersQuery = Order::where('users_id', $id) // Sửa 'users_id' thành 'user_id' nếu đúng là như vậy trong database
        ->with(['orderStatus', 'orderDetails']); // Eager loading cho orderStatus và orderDetails

    // Nếu có status, lọc theo trạng thái tương ứng
    if ($status != '') {
        $ordersQuery->whereHas('orderStatus', function ($query) use ($status) {
            switch ($status) {
                case 'pending':
                    $query->where('name', 'Chờ xác nhận');
                    break;
                case 'processing':
                    $query->where('name', 'Đang xử lý');
                    break;
                case 'shipping':
                    $query->where('name', 'Đang vận chuyển');
                    break;
                case 'delivered':
                    $query->where('name', 'Đã giao');
                    break;
                case 'cancelled':
                    $query->where('name', 'Đã hủy');
                    break;
                case 'refunded':
                    $query->where('name', 'Hoàn tiền');
                    break;
            }
        });
    }

    // Phân trang 7 đơn hàng mỗi trang
    $orders = $ordersQuery->paginate(7);

    // Lấy danh mục (categories) nếu cần
    $categories = Category::all();

    // Trả về view với các dữ liệu đã chuẩn bị
    return view('user.order', compact('orders', 'user', 'categories', 'status'));
}

    


    public function postOrders(Request $request, $id)
    {
        // Bổ sung code tại đây
    }

    public function getProfile()
    {
            $user = Auth::user(); // Lấy thông tin người dùng hiện tại
            return view('user.profile', compact('user')); // Trả về view hồ sơ
    }

    public function postProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'password' => ['nullable', 'confirmed'],
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        

        // Cập nhật thông tin người dùng
        $user->name =  $request->input('name');
        
        if (!empty($request->password)) $user->password = Hash::make($request->password);

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar); // Xóa ảnh cũ nếu có
            }
            $avatarPath = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $avatarPath;
        }
        
        $user->save();

        return redirect()->route('user.home')->with('success', 'Đã cập nhật thông tin thành công.');
    }

    public function postLogin(Request $request)
    {
        $credentials = $request->only('email', 'password');
    
        if (Auth::attempt($credentials)) {
            return redirect()->route('frontend.home');
        }
    
        return back()->withErrors(['email' => 'Email hoặc mật khẩu không đúng.'])->withInput();
    }
    
    public function postLogout(Request $request)
    {
        Log::info('Đang thực hiện đăng xuất'); // Ghi log để kiểm tra
        Auth::logout();
        return redirect()->route('frontend.home');
    }
}