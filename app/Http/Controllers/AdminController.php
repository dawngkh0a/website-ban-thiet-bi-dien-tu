<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\OrderStatus;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function getHome()
    {
        // Tổng số đơn hàng
        $totalOrders = Order::count();

        // Tổng doanh thu từ đơn hàng đã giao (order_statuses_id = 3 giả sử là "Đã giao")
        $totalRevenue = Order::where('order_statuses_id', 3)->sum('total_price');

        // Tổng số sản phẩm
        $totalProducts = Product::count();

        // Đếm số đơn theo từng trạng thái
        $statusCounts = Order::join('order_statuses', 'orders.order_statuses_id', '=', 'order_statuses.id')
            ->select('order_statuses.name', DB::raw('COUNT(*) as total'))
            ->groupBy('order_statuses.name')
            ->pluck('total', 'name');

        // Thống kê doanh thu theo ngày
        $dailyRevenue = Order::where('order_statuses_id', 3)
            ->selectRaw('DATE(created_at) as date, SUM(total_price) as total')
            ->groupByRaw('DATE(created_at)')
            ->orderBy('date')
            ->pluck('total', 'date');
        // Doanh thu theo tháng (chỉ tính đơn đã giao)
        $monthlyRevenue = Order::where('order_statuses_id', 3)
            ->selectRaw('MONTH(created_at) as month, SUM(total_price) as total')
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'month');
        // Theo năm
        $yearlyRevenue = Order::where('order_statuses_id', 3)
            ->selectRaw('YEAR(created_at) as label, SUM(total_price) as total')
            ->groupByRaw('YEAR(created_at)')
            ->orderBy('label')
            ->pluck('total', 'label');

        // Đánh giá mới nhất
        $recentReviews = Review::with('product')->latest()->take(5)->get();

        // Trả về view kèm dữ liệu
        return view('admin.home', compact(
            'totalOrders',
            'totalRevenue',
            'totalProducts',
            'statusCounts',
            'dailyRevenue',
            'monthlyRevenue',
            'yearlyRevenue',
            'recentReviews'
        ));
    }
    
}