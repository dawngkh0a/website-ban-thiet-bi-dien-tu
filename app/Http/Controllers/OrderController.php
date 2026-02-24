<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\OrderStatus;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Hiển thị danh sách đơn hàng
    public function getList(Request $request)
    {
        $statuses = OrderStatus::all(); // Lấy danh sách trạng thái
    
        $query = Order::with(['user', 'orderStatus', 'orderDetails.product']);
    
        if ($request->has('order_statuses_id') && $request->order_statuses_id != '') {
            $query->where('order_statuses_id', $request->order_statuses_id);
        }
    
        $orders = $query->latest()->paginate(15);
    
        return view('admin.orders.index', compact('orders', 'statuses'));
    }
    

    // Hiển thị form lấy cart từ user hoặc session của khách chưa đăng nhập
    public function getCreate()
    {
       
    }

    // Xử lý thêm đơn hàng mới
    public function postCreate(Request $request)
    {
        
    }

    // Hiển thị form chỉnh sửa đơn hàng
    public function getEdit($id)
{
    $order = Order::findOrFail($id);  // Lấy thông tin đơn hàng theo ID
    $status = OrderStatus::all();  // Lấy tất cả trạng thái đơn hàng
    return view('admin.orders.edit', compact('order', 'status'));  // Truyền biến 'order' vào view
}

    // Xử lý cập nhật trạng thái đơn hàng
public function postEdit(Request $request, $id)
{

    // Xác thực dữ liệu từ form
    $request->validate([
        'order_statuses_id' => ['required', 'exists:order_statuses,id'],  // Chỉ xác thực trường status_id
    ]);

    // Tìm đơn hàng theo ID
    $order = Order::findOrFail($id);

    // Cập nhật trạng thái đơn hàng
    $order->update([
        'order_statuses_id' => $request->order_statuses_id,  // Chỉ cập nhật trạng thái
    ]);

    // Quay lại trang danh sách đơn hàng sau khi cập nhật thành công
    return redirect()->route('admin.orders');
}


    // Xóa đơn hàng
    public function getDelete($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        return redirect()->route('admin.orders');
    }
}
